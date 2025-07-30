<?php

namespace App\Http\Controllers;

use App\Models\Todo;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class TodoController extends Controller
{
    public function index(Request $request)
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

        if ($request->ajax()) {
            return response()->json([
                'todos' => $todos,
                'stats' => $stats
            ]);
        }

        return view('todos.index', compact('todos', 'stats', 'filter'));
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'priority' => 'required|in:low,medium,high'
        ]);

        $todo = Todo::create($validated);

        return response()->json([
            'success' => true,
            'todo' => $todo,
            'message' => 'Task created successfully!'
        ]);
    }

    public function update(Request $request, Todo $todo): JsonResponse
    {
        $validated = $request->validate([
            'title' => 'sometimes|required|string|max:255',
            'description' => 'nullable|string',
            'priority' => 'sometimes|required|in:low,medium,high',
            'completed' => 'sometimes|boolean'
        ]);

        $todo->update($validated);

        return response()->json([
            'success' => true,
            'todo' => $todo,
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
            'todo' => $todo,
            'message' => $todo->completed ? 'Task completed!' : 'Task reopened!'
        ]);
    }
}
