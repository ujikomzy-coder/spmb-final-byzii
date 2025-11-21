<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LogAktivitas;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class LogAktivitasController extends Controller
{
    /**
     * Display all activity logs
     */
    public function index(Request $request)
    {
        $query = LogAktivitas::with('user')
                            ->orderBy('created_at', 'desc');

        // Filter by action type
        if ($request->action) {
            $query->where('action', $request->action);
        }

        // Filter by user
        if ($request->user) {
            $query->where('user_id', $request->user);
        }

        // Filter by date range
        if ($request->dari_tanggal && $request->sampai_tanggal) {
            $query->whereBetween('created_at', [
                $request->dari_tanggal . ' 00:00:00',
                $request->sampai_tanggal . ' 23:59:59'
            ]);
        }

        // Search by target_type or target_id
        if ($request->search) {
            $query->where(function($q) use ($request) {
                $q->where('target_type', 'LIKE', '%' . $request->search . '%')
                  ->orWhere('target_id', 'LIKE', '%' . $request->search . '%')
                  ->orWhere('action', 'LIKE', '%' . $request->search . '%');
            });
        }

        $logs = $query->paginate(50);

        $users = User::all();
        $actions = LogAktivitas::distinct('action')->pluck('action');

        // Calculate stats
        $stats = [
            'total_logs' => LogAktivitas::count(),
            'today_logs' => LogAktivitas::whereDate('created_at', Carbon::today())->count(),
            'this_week' => LogAktivitas::whereBetween('created_at', [
                Carbon::now()->startOfWeek(),
                Carbon::now()->endOfWeek()
            ])->count(),
            'this_month' => LogAktivitas::whereMonth('created_at', Carbon::now()->month)->count(),
        ];

        return view('admin.log-aktivitas.index', compact('logs', 'users', 'actions', 'stats'));
    }

    /**
     * Show single log detail
     */
    public function show(LogAktivitas $logAktivitas)
    {
        $logAktivitas->load('user');
        return view('admin.log-aktivitas.show', compact('logAktivitas'));
    }

    /**
     * Get logs by user
     */
    public function byUser(User $user)
    {
        $logs = LogAktivitas::where('user_id', $user->id)
                           ->with('user')
                           ->orderBy('created_at', 'desc')
                           ->paginate(50);

        $stats = [
            'total' => LogAktivitas::where('user_id', $user->id)->count(),
            'approvals' => LogAktivitas::where('user_id', $user->id)
                                      ->where('action', 'APPROVE')
                                      ->count(),
            'rejections' => LogAktivitas::where('user_id', $user->id)
                                       ->where('action', 'REJECT')
                                       ->count(),
        ];

        return view('admin.log-aktivitas.by-user', compact('logs', 'user', 'stats'));
    }

    /**
     * Get logs by action type
     */
    public function byAction($action)
    {
        $logs = LogAktivitas::where('action', $action)
                           ->with('user')
                           ->orderBy('created_at', 'desc')
                           ->paginate(50);

        $actionStats = LogAktivitas::where('action', $action)
                                  ->selectRaw('DATE(created_at) as date, COUNT(*) as count')
                                  ->groupBy('date')
                                  ->orderBy('date', 'desc')
                                  ->get();

        return view('admin.log-aktivitas.by-action', compact('logs', 'action', 'actionStats'));
    }

    /**
     * Export logs to Excel
     */
    public function exportExcel(Request $request)
    {
        $query = LogAktivitas::with('user')->orderBy('created_at', 'desc');

        if ($request->action) {
            $query->where('action', $request->action);
        }

        if ($request->user) {
            $query->where('user_id', $request->user);
        }

        if ($request->dari_tanggal && $request->sampai_tanggal) {
            $query->whereBetween('created_at', [
                $request->dari_tanggal . ' 00:00:00',
                $request->sampai_tanggal . ' 23:59:59'
            ]);
        }

        $logs = $query->get();

        // Create Excel export
        $filename = 'activity_logs_' . date('Y-m-d_H-i-s') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"'
        ];

        $callback = function() use ($logs) {
            $file = fopen('php://output', 'w');
            
            // Header row
            fputcsv($file, ['User', 'Action', 'Target Type', 'Target ID', 'IP Address', 'User Agent', 'Created At']);

            // Data rows
            foreach ($logs as $log) {
                fputcsv($file, [
                    $log->user->name ?? 'Unknown',
                    $log->action,
                    $log->target_type,
                    $log->target_id,
                    $log->ip_address,
                    substr($log->user_agent, 0, 50),
                    $log->created_at->format('Y-m-d H:i:s')
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Delete old logs (older than X days)
     */
    public function deleteOldLogs(Request $request)
    {
        $request->validate([
            'days' => 'required|integer|min:7|max:365'
        ]);

        $days = $request->days;
        $beforeDate = Carbon::now()->subDays($days);

        $deletedCount = LogAktivitas::where('created_at', '<', $beforeDate)->delete();

        return back()->with('success', "Berhasil menghapus $deletedCount log yang lebih lama dari $days hari");
    }

    /**
     * Log activity helper (static method to be called from anywhere)
     */
    public static function createLog($action, $target_type, $target_id, $data_lama = null, $data_baru = null)
    {
        try {
            LogAktivitas::create([
                'user_id' => Auth::id(),
                'action' => $action,
                'target_type' => $target_type,
                'target_id' => $target_id,
                'data_lama' => $data_lama,
                'data_baru' => $data_baru,
                'ip_address' => request()->ip(),
                'user_agent' => request()->userAgent(),
            ]);
        } catch (\Exception $e) {
            // Silently fail if logging fails
        }
    }
}
