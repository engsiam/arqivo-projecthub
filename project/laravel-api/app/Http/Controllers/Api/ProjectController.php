<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Models\Project;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
class ProjectController extends Controller {
    public function index(Request $request): JsonResponse {
        $query = Project::query()->with(['client','tasks'])->latest();
        if ($s = $request->query('search')) {
            $query->where(fn ($q) => $q->where('name','like',"%$s%"));
        }
        if ($status = $request->query('status')) $query->where('status', $status);
        return response()->json($query->paginate(min((int) $request->query('per_page', 15), 100)));
    }
    public function store(Request $request): JsonResponse {
        $data = $request->validate([
            'client_id' => 'required|exists:clients,id',
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'in:planning,in_progress,review,completed,on_hold',
            'priority' => 'in:low,medium,high,urgent',
            'budget' => 'numeric|min:0',
            'deadline' => 'nullable|date'
        ]);
        return response()->json(Project::create($data)->load(['client','tasks']), 201);
    }
    public function show(Project $project): JsonResponse {
        return response()->json($project->load(['client','tasks']));
    }
    public function update(Request $request, Project $project): JsonResponse {
        $data = $request->validate([
            'client_id' => 'sometimes|exists:clients,id',
            'name' => 'sometimes|string|max:255',
            'description' => 'nullable|string',
            'status' => 'in:planning,in_progress,review,completed,on_hold',
            'priority' => 'in:low,medium,high,urgent',
            'budget' => 'numeric|min:0',
            'deadline' => 'nullable|date'
        ]);
        $project->update($data);
        return response()->json($project->load(['client','tasks']));
    }
    public function destroy(Request $request, Project $project): JsonResponse {
        abort_unless($request->user()->role === 'admin', 403, 'Only admins can delete.');
        $project->delete();
        return response()->json(['message' => 'Deleted.']);
    }
}
