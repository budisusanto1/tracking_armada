<?php

namespace App\Http\Controllers;
use App\Models\User;
use App\Models\Armada;
use App\Models\Driver;
use App\Models\Jadwal;
use App\Models\Tracking;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Http\Controllers\Controller;
use App\Services\ActivityLogService;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('admin');
    }

    public function dashboard()
    {
        $totalArmada = Armada::count();
        $totalDriver = Driver::count();
        $activeSchedules = Jadwal::where('waktu_berangkat', '>=', now())->count();
        $activeTracking = Tracking::where('waktu', '>=', now()->subHours(1))->count();

        return view('admin.dashboard', compact('totalArmada', 'totalDriver', 'activeSchedules', 'activeTracking'));
    }

    public function armadaIndex()
    {
        $armadas = Armada::with('driver.user')->get();
        return view('admin.armada.index', compact('armadas'));
    }

    public function armadaCreate()
    {
        $users = User::where('level', 3)->whereDoesntHave('driver')->get();
        return view('admin.armada.create', compact('users'));
    }

    public function armadaEdit($id)
    {
        $armada = Armada::findOrFail($id);
        return view('admin.armada.edit', compact('armada'));
    }

    public function armadaStore(Request $request)
    {
        $request->validate([
            'no_polisi' => 'required|unique:armada,no_polisi',
            'tipe' => 'required',
            'kapasitas' => 'nullable|integer',
            'driver_user_id' => 'nullable|exists:users,id',
        ]);

        $armada = Armada::create($request->only(['no_polisi','tipe','kapasitas']));

        ActivityLogService::logCreate($armada, "Created new armada: {$armada->no_polisi}");

        // Optional: create driver assignment if provided
        if ($request->filled('driver_user_id')) {
            Driver::create([
                'id_user' => $request->driver_user_id,
                'id_armada' => $armada->id_armada,
                'kontak' => $request->input('kontak'),
            ]);
        }

        return redirect()->route('admin.armada.index')->with('success', 'Armada berhasil ditambahkan');
    }

    public function armadaUpdate(Request $request, $id)
    {
        $armada = Armada::findOrFail($id);
        $request->validate([
            'no_polisi' => [
                'required',
                Rule::unique('armada', 'no_polisi')->ignore($armada->id_armada, 'id_armada'),
            ],
            'tipe' => 'required',
            'kapasitas' => 'nullable|integer',
            'driver_user_id' => 'nullable|exists:users,id',
        ]);

        $old = $armada->getOriginal();
        $armada->update($request->only(['no_polisi','tipe','kapasitas']));
        ActivityLogService::logUpdate($armada, array_diff_assoc($armada->getAttributes(), $old), "Updated armada: {$armada->no_polisi}");

        // Handle driver assignment changes
        $selectedUserId = $request->input('driver_user_id');
        $currentDriver = $armada->driver; // hasOne
        if ($selectedUserId) {
            if ($currentDriver) {
                $currentDriver->update([
                    'id_user' => $selectedUserId,
                    'kontak' => $request->input('kontak')
                ]);
            } else {
                Driver::create([
                    'id_user' => $selectedUserId,
                    'id_armada' => $armada->id_armada,
                    'kontak' => $request->input('kontak')
                ]);
            }
        } else {
            // remove driver if exists and user cleared selection
            if ($currentDriver) {
                $currentDriver->delete();
            }
        }

        return redirect()->route('admin.armada.index')->with('success', 'Armada berhasil diperbarui');
    }

    public function armadaDestroy($id)
    {
        $armada = Armada::findOrFail($id);
        $nopol = $armada->no_polisi;
        $armada->delete();
        ActivityLogService::logDelete($armada, "Deleted armada: {$nopol}");
        return redirect()->route('admin.armada.index')->with('success', 'Armada berhasil dihapus');
    }

    public function jadwalIndex()
    {
        $jadwals = Jadwal::with('armada')->orderBy('waktu_berangkat', 'desc')->get();
        return view('admin.jadwal.index', compact('jadwals'));
    }

    public function jadwalCreate()
    {
        $armadas = Armada::where('status', 'aktif')->get();
        return view('admin.jadwal.create', compact('armadas'));
    }

    public function jadwalStore(Request $request)
    {
        $request->validate([
            'id_armada' => 'required|exists:armada,id_armada',
            'tujuan' => 'required',
            'waktu_berangkat' => 'required|date|after:now',
            'estimasi_tiba' => 'required|date|after:waktu_berangkat',
        ]);

        $jadwal = Jadwal::create($request->all());

        ActivityLogService::logCreate($jadwal, "Created new schedule: {$jadwal->tujuan}");

        return redirect()->route('admin.jadwal.index')->with('success', 'Jadwal berhasil ditambahkan');
    }

    public function jadwalShow(Jadwal $jadwal)
    {
        $jadwal->load('armada');
        return response()->json($jadwal);
    }

    public function jadwalEdit(Jadwal $jadwal)
    {
        $armadas = Armada::where('status', 'aktif')->get();
        return view('admin.jadwal.edit', compact('jadwal','armadas'));
    }

    public function jadwalUpdate(Request $request, Jadwal $jadwal)
    {
        $request->validate([
            'id_armada' => 'required|exists:armada,id_armada',
            'tujuan' => 'required',
            'waktu_berangkat' => 'required|date',
            'estimasi_tiba' => 'required|date|after:waktu_berangkat',
        ]);

        $old = $jadwal->getOriginal();
        $jadwal->update($request->only(['id_armada','tujuan','waktu_berangkat','estimasi_tiba']));
        ActivityLogService::logUpdate($jadwal, array_diff_assoc($jadwal->getAttributes(), $old), 'Updated schedule');

        return redirect()->route('admin.jadwal.index')->with('success', 'Jadwal berhasil diperbarui');
    }

    public function jadwalDestroy(Jadwal $jadwal)
    {
        $jadwal->delete();
        return response()->json(['success' => true]);
    }

    public function trackingIndex()
    {
        $trackings = Tracking::with('armada.driver.user')
            ->orderBy('waktu', 'desc')
            ->get()
            ->groupBy('id_armada');

        return view('admin.tracking.index', compact('trackings'));
    }

    public function trackingMap()
    {
        $armadas = Armada::with(['latestTracking', 'driver.user'])->get();
        return view('admin.tracking.map', compact('armadas'));
    }

    public function trackingData()
    {
        $latest = Tracking::with('armada')
            ->orderBy('waktu', 'desc')
            ->get()
            ->unique('id_armada')
            ->values();
        return response()->json($latest);
    }

    public function driverIndex()
    {
        $drivers = Driver::with(['user', 'armada'])->get();
        return view('admin.driver.index', compact('drivers'));
    }

    public function driverCreate()
    {
        // Tampilkan juga data meski status null; fokus ke yang belum punya driver
        $users = User::where('level', 3)
            ->whereDoesntHave('driver')
            ->orderBy('nama')
            ->get();
        $armadas = Armada::where(function($q){
                $q->where('status', 'aktif')->orWhereNull('status');
            })
            ->whereDoesntHave('driver')
            ->orderBy('no_polisi')
            ->get();
        return view('admin.driver.create', compact('users', 'armadas'));
    }

    public function driverEdit($id)
    {
        $driver = Driver::with(['user','armada'])->findOrFail($id);
        $armadas = Armada::where(function($q){
                $q->where('status','aktif')->orWhereNull('status');
            })
            ->where(function($q) use ($driver) {
                $q->whereDoesntHave('driver')->orWhere('id_armada', $driver->id_armada);
            })
            ->orderBy('no_polisi')
            ->get();
        $users = User::where('level', 3)
            ->where(function($q) use ($driver) {
                $q->whereDoesntHave('driver')->orWhere('id', $driver->id_user);
            })
            ->orderBy('nama')
            ->get();
        return view('admin.driver.edit', compact('driver','users','armadas'));
    }

    public function driverStore(Request $request)
    {
        $request->validate([
            'id_user' => 'required|exists:users,id',
            'id_armada' => 'required|exists:armada,id_armada',
            'kontak' => 'nullable',
        ]);

        $driver = Driver::create($request->all());

        ActivityLogService::logCreate($driver, "Created new driver assignment");

        return redirect()->route('admin.driver.index')->with('success', 'Driver berhasil ditambahkan');
    }

    public function driverUpdate(Request $request, $id)
    {
        $driver = Driver::findOrFail($id);
        $request->validate([
            'id_user' => 'required|exists:users,id',
            'id_armada' => 'required|exists:armada,id_armada',
            'kontak' => 'nullable',
        ]);

        $old = $driver->getOriginal();
        $driver->update($request->only(['id_user','id_armada','kontak']));
        ActivityLogService::logUpdate($driver, array_diff_assoc($driver->getAttributes(), $old), 'Updated driver assignment');

        return redirect()->route('admin.driver.index')->with('success', 'Driver berhasil diperbarui');
    }

    public function driverDestroy($id)
    {
        $driver = Driver::findOrFail($id);
        $driver->delete();
        ActivityLogService::logDelete($driver, 'Deleted driver assignment');
        return redirect()->route('admin.driver.index')->with('success', 'Driver berhasil dihapus');
    }

    public function laporanHarian()
    {
        $today = now()->toDateString();
        $jadwals = Jadwal::with(['armada.driver.user', 'riwayatPerjalanan'])
            ->whereDate('waktu_berangkat', $today)
            ->get();

        return view('admin.laporan.harian', compact('jadwals', 'today'));
    }
}
