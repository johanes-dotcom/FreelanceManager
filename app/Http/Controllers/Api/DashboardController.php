<?php

namespace App\Http\Controllers\Api;

use App\Models\Client;
use App\Models\Invoice;
use App\Models\Project;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    /**
     * Get dashboard statistics.
     */
    public function statistics(Request $request)
    {
        $userId = Auth::id();

        $stats = [
            'total_clients' => Client::where('user_id', $userId)->count(),
            'total_projects' => Project::whereHas('client', function ($q) use ($userId) {
                $q->where('user_id', $userId);
            })->count(),
            'total_invoices' => Invoice::whereHas('project.client', function ($q) use ($userId) {
                $q->where('user_id', $userId);
            })->count(),
            'total_revenue' => Invoice::whereHas('project.client', function ($q) use ($userId) {
                $q->where('user_id', $userId);
            })->where('status', Invoice::STATUS_PAID)->sum('amount'),
            'tasks_completed' => Task::whereHas('project.client', function ($q) use ($userId) {
                $q->where('user_id', $userId);
            })->where('status', Task::STATUS_DONE)->count(),
            'tasks_pending' => Task::whereHas('project.client', function ($q) use ($userId) {
                $q->where('user_id', $userId);
            })->whereIn('status', [Task::STATUS_TODO, Task::STATUS_DOING])->count(),
        ];

        return response()->json([
            'success' => true,
            'data' => $stats,
        ]);
    }

    /**
     * Get monthly revenue data.
     */
    public function monthlyRevenue(Request $request)
    {
        $userId = Auth::id();
        $year = $request->get('year', now()->year);

        $monthlyRevenue = Invoice::whereHas('project.client', function ($q) use ($userId) {
            $q->where('user_id', $userId);
        })
        ->where('status', Invoice::STATUS_PAID)
        ->whereYear('created_at', $year)
        ->select(
            DB::raw('MONTH(created_at) as month'),
            DB::raw('SUM(amount) as total')
        )
        ->groupBy('month')
        ->orderBy('month')
        ->get();

        $data = [];
        for ($i = 1; $i <= 12; $i++) {
            $data[$i] = 0;
        }
        foreach ($monthlyRevenue as $item) {
            $data[$item->month] = (float) $item->total;
        }

        return response()->json([
            'success' => true,
            'data' => $data,
            'year' => $year,
        ]);
    }

    /**
     * Get project status distribution.
     */
    public function projectStatusDistribution()
    {
        $userId = Auth::id();

        $distribution = Project::whereHas('client', function ($q) use ($userId) {
            $q->where('user_id', $userId);
        })
        ->select('status', DB::raw('count(*) as count'))
        ->groupBy('status')
        ->get()
        ->pluck('count', 'status')
        ->toArray();

        $statuses = ['planning', 'progress', 'completed', 'cancelled'];
        $result = [];
        foreach ($statuses as $status) {
            $result[$status] = $distribution[$status] ?? 0;
        }

        return response()->json([
            'success' => true,
            'data' => $result,
        ]);
    }
}

