<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\Project;
use App\Models\Task;
use Illuminate\Http\JsonResponse;
class DashboardController extends Controller {
    public function __invoke(): JsonResponse {
        return response()->json([
            'clients' => Client::count(),
            'projects' => Project::count(),
            'active_projects' => Project::where('status','in_progress')->count(),
            'tasks' => Task::count(),
            'tasks_done' => Task::where('status','done')->count(),
            'total_budget' => (float) Project::sum('budget'),
            'projects_by_status' => Project::selectRaw('status, count(*) as total')->groupBy('status')->pluck('total','status'),
            'recent_projects' => Project::with('client')->latest()->limit(5)->get(),
        ]);
    }
}
