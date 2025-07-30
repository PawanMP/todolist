<div class="todo-item {{ $todo->completed ? 'completed' : '' }}" data-todo-id="{{ $todo->id }}">
    <div class="todo-checkbox {{ $todo->completed ? 'checked' : '' }}" onclick="toggleTodo({{ $todo->id }})">
        <i class="fas fa-check check-icon"></i>
    </div>
    <div class="todo-content">
        <div class="todo-text">{{ $todo->title }}</div>
        @if($todo->description)
            <div class="todo-description">{{ $todo->description }}</div>
        @endif
        <div class="todo-meta">
            <span class="priority-badge priority-{{ $todo->priority }}">{{ $todo->priority }} priority</span>
            <span><i class="fas fa-clock"></i> {{ $todo->created_at->format('M j, Y') }}</span>
        </div>
    </div>
    <div class="todo-actions">
        <button class="action-btn delete-btn" onclick="deleteTodo({{ $todo->id }})" title="Delete task">
            <i class="fas fa-trash"></i>
        </button>
    </div>
</div>
