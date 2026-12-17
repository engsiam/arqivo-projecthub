<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Models\Task;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
class TaskController extends Controller {
    public function index(Request $request): JsonResponse {
        $query = Task::query()->with(['project','assignee'])->latest();
        if ($s = $request->query('search')) {
            $query->where(fn ($q) => $q->where('title','like',"%$s%"));
        }
        if ($status = $request->query('status')) $query->where('status', $status);
        return response()->json($query->paginate(min((int) $request->query('per_page', 15), 100)));
    }
    public function store(Request $request): JsonResponse {
        $data = $request->validate([
            'project_id' => 'required|exists:projects,id',
            'assignee_id' => 'nullable|exists:users,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'status' => 'in:todo,in_progress,review,done',
            'priority' => 'in:low,medium,high,urgent',
            'due_date' => 'nullable|date'
        ]);
        return response()->json(Task::create($data)->load(['project','assignee']), 201);
    }
    public function show(Task $task): JsonResponse {
        return response()->json($task->load(['project','assignee']));
    }
    public function update(Request $request, Task $task): JsonResponse {
        $data = $request->validate([
            'project_id' => 'sometimes|exists:projects,id',
            'assignee_id' => 'nullable|exists:users,id',
            'title' => 'sometimes|string|max:255',
            'description' => 'nullable|string',
            'status' => 'in:todo,in_progress,review,done',
            'priority' => 'in:low,medium,high,urgent',
            'due_date' => 'nullable|date'
        ]);
        $task->update($data);
        return response()->json($task->load(['project','assignee']));
    }
    public function destroy(Request $request, Task $task): JsonResponse {
        abort_unless($request->user()->role === 'admin', 403, 'Only admins can delete.');
        $task->delete();
        return response()->json(['message' => 'Deleted.']);
    }
}
