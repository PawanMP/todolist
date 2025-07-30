<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\TodoRequest;
use App\Models\Todo;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TodoApiController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $filter = $request->get('filter', 'all');

        $query = Todo::query()->orderBy('created_at', 'desc');

        switch ($filter) {
            case 'active':
                $query->active();
                break;
            case 'completed':
                $query->completed();
                break;
            case 'high':
                $query->highPriority();
                break;
        }

        $todos = $query->get();

        $stats = [
            'total' => Todo::count(),
            'completed' => Todo::completed()->count(),
            'active' => Todo::active()->count(),
            'completion_rate' => Todo::count() > 0 ?
                round((Todo::completed()->count() / Todo::count()) * 100) : 0
        ];

        return response()->json([
            'success' => true,
            'data' => [
                'todos' => $todos,
                'stats' => $stats
            ]
        ]);
    }

    public function store(TodoRequest $request): JsonResponse
    {
        $todo = Todo::create($request->validated());

        return response()->json([
            'success' => true,
            'data' => $todo,
            'message' => 'Task created successfully!'
        ], 201);
    }

    public function show(Todo $todo): JsonResponse
    {
        return response()->json([
            'success' => true,
            'data' => $todo
        ]);
    }

    public function update(TodoRequest $request, Todo $todo): JsonResponse
    {
        $todo->update($request->validated());

        return response()->json([
            'success' => true,
            'data' => $todo,
            'message' => 'Task updated successfully!'
        ]);
    }

    public function destroy(Todo $todo): JsonResponse
    {
        $todo->delete();

        return response()->json([
            'success' => true,
            'message' => 'Task deleted successfully!'
        ]);
    }

    public function toggle(Todo $todo): JsonResponse
    {
        $todo->update(['completed' => !$todo->completed]);

        return response()->json([
            'success' => true,
            'data' => $todo,
            'message' => $todo->completed ? 'Task completed!' : 'Task reopened!'
        ]);
    }

    public function bulkUpdate(Request $request): JsonResponse
    {
        $request->validate([
            'action' => 'required|in:complete_all,delete_completed,delete_all',
        ]);

        $action = $request->get('action');
        $count = 0;

        switch ($action) {
            case 'complete_all':
                $count = Todo::active()->update(['completed' => true]);
                $message = "Completed {$count} tasks";
                break;
            case 'delete_completed':
                $count = Todo::completed()->count();
                Todo::completed()->delete();
                $message = "Deleted {$count} completed tasks";
                break;
            case 'delete_all':
                $count = Todo::count();
                Todo::truncate();
                $message = "Deleted all {$count} tasks";
                break;
        }

        return response()->json([
            'success' => true,
            'message' => $message,
            'count' => $count
        ]);
    }
}
