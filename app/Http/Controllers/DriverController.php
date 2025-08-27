<?php

namespace App\Http\Controllers;

use App\Models\Driver;
use App\Models\Jadwal;
use App\Models\Tracking;
use App\Models\RiwayatPerjalanan;
use App\Services\ActivityLogService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DriverController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('driver');
    }

    public function dashboard()
    {
        $user = Auth::user();
        $driver = $user->driver;
        
        if (!$driver) {
            return redirect()->back()->with('error', 'Driver tidak ditemukan');
        }

        $armada = $driver->armada;
        $jadwalHariIni = Jadwal::where('id_armada', $armada->id_armada)
            ->whereDate('waktu_berangkat', now()->toDateString())
            ->first();

        $latestTracking = Tracking::where('id_armada', $armada->id_armada)
            ->latest('waktu')
            ->first();

        return view('driver.dashboard', compact('driver', 'armada', 'jadwalHariIni', 'latestTracking'));
    }

    public function updateLocation(Request $request)
    {
        $request->validate([
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'status' => 'required|in:On Time,Delayed,Out of Route',
        ]);

        $user = Auth::user();
        $driver = $user->driver;

        if (!$driver) {
            return response()->json(['error' => 'Driver tidak ditemukan'], 404);
        }

        $tracking = Tracking::create([
            'id_armada' => $driver->id_armada,
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            'status' => $request->status,
        ]);

        // Log GPS update
        ActivityLogService::logGpsUpdate($tracking, $driver->armada);

        return response()->json([
            'success' => true,
            'message' => 'Lokasi berhasil diperbarui',
            'tracking' => $tracking
        ]);
    }

    public function jadwalHariIni()
    {
        $user = Auth::user();
        $driver = $user->driver;

        if (!$driver) {
            return redirect()->back()->with('error', 'Driver tidak ditemukan');
        }

        $jadwals = Jadwal::where('id_armada', $driver->id_armada)
            ->whereDate('waktu_berangkat', now()->toDateString())
            ->orderBy('waktu_berangkat')
            ->get();

        return view('driver.jadwal', compact('jadwals'));
    }

    public function riwayatPerjalanan()
    {
        $user = Auth::user();
        $driver = $user->driver;

        if (!$driver) {
            return redirect()->back()->with('error', 'Driver tidak ditemukan');
        }

        $riwayat = RiwayatPerjalanan::with(['jadwal'])
            ->whereHas('jadwal', function ($query) use ($driver) {
                $query->where('id_armada', $driver->id_armada);
            })
            ->orderBy('waktu_mulai', 'desc')
            ->get();

        return view('driver.riwayat', compact('riwayat'));
    }

    public function mulaiPerjalanan(Request $request)
    {
        $request->validate([
            'id_jadwal' => 'required|exists:jadwal,id_jadwal',
        ]);

        $user = Auth::user();
        $driver = $user->driver;

        if (!$driver) {
            return response()->json(['error' => 'Driver tidak ditemukan'], 404);
        }

        // Check if jadwal belongs to this driver's armada
        $jadwal = Jadwal::where('id_jadwal', $request->id_jadwal)
            ->where('id_armada', $driver->id_armada)
            ->first();

        if (!$jadwal) {
            return response()->json(['error' => 'Jadwal tidak ditemukan'], 404);
        }

        // Create or update travel history
        $riwayat = RiwayatPerjalanan::updateOrCreate(
            ['id_jadwal' => $request->id_jadwal],
            ['waktu_mulai' => now()]
        );

        // Log journey start
        ActivityLogService::logJourneyStart($jadwal, $driver);

        return response()->json([
            'success' => true,
            'message' => 'Perjalanan dimulai',
            'riwayat' => $riwayat
        ]);
    }

    public function selesaiPerjalanan(Request $request)
    {
        $request->validate([
            'id_jadwal' => 'required|exists:jadwal,id_jadwal',
            'jarak_tempuh' => 'nullable|numeric',
            'keterangan' => 'nullable|string',
        ]);

        $user = Auth::user();
        $driver = $user->driver;

        if (!$driver) {
            return response()->json(['error' => 'Driver tidak ditemukan'], 404);
        }

        // Check if jadwal belongs to this driver's armada
        $jadwal = Jadwal::where('id_jadwal', $request->id_jadwal)
            ->where('id_armada', $driver->id_armada)
            ->first();

        if (!$jadwal) {
            return response()->json(['error' => 'Jadwal tidak ditemukan'], 404);
        }

        // Update travel history
        $riwayat = RiwayatPerjalanan::where('id_jadwal', $request->id_jadwal)->first();
        
        if ($riwayat) {
            $riwayat->update([
                'waktu_selesai' => now(),
                'jarak_tempuh' => $request->jarak_tempuh,
                'keterangan' => $request->keterangan,
            ]);
        }

        // Log journey end
        ActivityLogService::logJourneyEnd($jadwal, $driver, $request->jarak_tempuh);

        return response()->json([
            'success' => true,
            'message' => 'Perjalanan selesai',
            'riwayat' => $riwayat
        ]);
    }
}
