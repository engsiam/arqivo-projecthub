<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Models\Client;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
class ClientController extends Controller {
    public function index(Request $request): JsonResponse {
        $query = Client::query()->with(['projects'])->latest();
        if ($s = $request->query('search')) {
            $query->where(fn ($q) => $q->where('name','like',"%$s%")->orWhere('company','like',"%$s%"));
        }
        if ($status = $request->query('status')) $query->where('status', $status);
        return response()->json($query->paginate(min((int) $request->query('per_page', 15), 100)));
    }
    public function store(Request $request): JsonResponse {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'company' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:30',
            'status' => 'in:active,inactive'
        ]);
        return response()->json(Client::create($data)->load(['projects']), 201);
    }
    public function show(Client $client): JsonResponse {
        return response()->json($client->load(['projects']));
    }
    public function update(Request $request, Client $client): JsonResponse {
        $data = $request->validate([
            'name' => 'sometimes|string|max:255',
            'company' => 'sometimes|string|max:255',
            'email' => 'sometimes|email|max:255',
            'phone' => 'nullable|string|max:30',
            'status' => 'in:active,inactive'
        ]);
        $client->update($data);
        return response()->json($client->load(['projects']));
    }
    public function destroy(Request $request, Client $client): JsonResponse {
        abort_unless($request->user()->role === 'admin', 403, 'Only admins can delete.');
        $client->delete();
        return response()->json(['message' => 'Deleted.']);
    }
}
