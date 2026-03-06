<?php

namespace App\Http\Controllers;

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
     * Create a new controller instance.
     */
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display the dashboard.
     */
    public function index()
    {
        $userId = Auth::id();

        // Get counts for dashboard
        $totalClients = Client::where('user_id', $userId)->count();
        
        $totalProjects = Project::whereHas('client', function ($q) use ($userId) {
            $q->where('user_id', $userId);
        })->count();

        $totalInvoices = Invoice::whereHas('project.client', function ($q) use ($userId) {
            $q->where('user_id', $userId);
        })->count();

        // Calculate total revenue (paid invoices)
        $totalRevenue = Invoice::whereHas('project.client', function ($q) use ($userId) {
            $q->where('user_id', $userId);
        })->where('status', Invoice::STATUS_PAID)->sum('amount');

        // Task statistics
        $tasksCompleted = Task::whereHas('project.client', function ($q) use ($userId) {
            $q->where('user_id', $userId);
        })->where('status', Task::STATUS_DONE)->count();

        $tasksPending = Task::whereHas('project.client', function ($q) use ($userId) {
            $q->where('user_id', $userId);
        })->whereIn('status', [Task::STATUS_TODO, Task::STATUS_DOING])->count();

        // Get recent projects
        $recentProjects = Project::whereHas('client', function ($q) use ($userId) {
            $q->where('user_id', $userId);
        })->with('client')->latest()->take(5)->get();

        // Get recent clients
        $recentClients = Client::where('user_id', $userId)->latest()->take(5)->get();

        // Get overdue tasks
        $overdueTasks = Task::whereHas('project.client', function ($q) use ($userId) {
            $q->where('user_id', $userId);
        })->overdue()->with('project.client')->get();

        // Get overdue invoices
        $overdueInvoices = Invoice::whereHas('project.client', function ($q) use ($userId) {
            $q->where('user_id', $userId);
        })->overdue()->with('project.client')->get();

        return view('dashboard.index', compact(
            'totalClients',
            'totalProjects',
            'totalInvoices',
            'totalRevenue',
            'tasksCompleted',
            'tasksPending',
            'recentProjects',
            'recentClients',
            'overdueTasks',
            'overdueInvoices'
        ));
    }

    /**
     * Get dashboard statistics as JSON (for API).
     */
    public function statistics()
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
     * Get monthly revenue data for charts.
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

        // Fill in missing months with 0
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

        // Ensure all statuses are present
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

