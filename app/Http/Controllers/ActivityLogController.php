<?php

namespace App\Http\Controllers;

use App\Models\LogActivity;
use App\Models\User;
use Illuminate\Http\Request;

class ActivityLogController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('admin');
    }

    /**
     * Display activity logs
     */
    public function index(Request $request)
    {
        $query = LogActivity::with('user');

        // Filter by user
        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        // Filter by action
        if ($request->filled('action')) {
            $query->where('action', $request->action);
        }

        // Filter by date range
        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $activities = $query->orderBy('created_at', 'desc')->paginate(20);

        // Get users for filter
        $users = User::orderBy('nama')->get();

        // Get unique actions for filter
        $actions = LogActivity::distinct()->pluck('action')->sort();

        return view('admin.activity-logs.index', compact('activities', 'users', 'actions'));
    }

    /**
     * Show activity log details
     */
    public function show(LogActivity $activity)
    {
        return view('admin.activity-logs.show', compact('activity'));
    }

    /**
     * Export activity logs
     */
    public function export(Request $request)
    {
        $query = LogActivity::with('user');

        // Apply filters
        if ($request->filled('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        if ($request->filled('action')) {
            $query->where('action', $request->action);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        $activities = $query->orderBy('created_at', 'desc')->get();

        // Generate CSV
        $filename = 'activity_logs_' . date('Y-m-d_H-i-s') . '.csv';
        
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function() use ($activities) {
            $file = fopen('php://output', 'w');
            
            // Add headers
            fputcsv($file, [
                'ID',
                'User',
                'Action',
                'Description',
                'IP Address',
                'User Agent',
                'Created At'
            ]);

            // Add data
            foreach ($activities as $activity) {
                fputcsv($file, [
                    $activity->id,
                    $activity->user ? $activity->user->nama : 'System',
                    $activity->action,
                    $activity->description,
                    $activity->ip_address,
                    $activity->user_agent,
                    $activity->created_at->format('Y-m-d H:i:s')
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Clear old activity logs
     */
    public function clear(Request $request)
    {
        $request->validate([
            'days' => 'required|integer|min:1|max:365'
        ]);

        $days = $request->days;
        $cutoffDate = now()->subDays($days);

        $deletedCount = LogActivity::where('created_at', '<', $cutoffDate)->delete();

        return redirect()->route('admin.activity-logs.index')
            ->with('success', "Berhasil menghapus {$deletedCount} log aktivitas yang lebih dari {$days} hari");
    }
}
