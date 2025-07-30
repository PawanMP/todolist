@extends('layouts.app')

@section('title', 'TaskFlow - Modern Todo App')

@section('content')
<div class="header">
    <h1><i class="fas fa-tasks"></i> TaskFlow</h1>
    <p>Your modern productivity companion</p>
</div>

<div class="main-content">
    <form id="todoForm" class="input-section">
        <input type="text" name="title" class="todo-input" id="todoTitle" placeholder="What needs to be done?" required>
        <textarea name="description" class="todo-input todo-textarea" id="todoDescription" placeholder="Add a description (optional)"></textarea>
        <select name="priority" class="priority-select" id="todoPriority">
            <option value="low">Low Priority</option>
            <option value="medium" selected>Medium Priority</option>
            <option value="high">High Priority</option>
        </select>
        <button type="submit" class="add-btn">
            <i class="fas fa-plus"></i>
            Add Task
        </button>
    </form>

    <div class="filter-section">
        <a href="{{ route('todos.index', ['filter' => 'all']) }}"
           class="filter-btn {{ $filter === 'all' ? 'active' : '' }}">All Tasks</a>
        <a href="{{ route('todos.index', ['filter' => 'active']) }}"
           class="filter-btn {{ $filter === 'active' ? 'active' : '' }}">Active</a>
        <a href="{{ route('todos.index', ['filter' => 'completed']) }}"
           class="filter-btn {{ $filter === 'completed' ? 'active' : '' }}">Completed</a>
        <a href="{{ route('todos.index', ['filter' => 'high']) }}"
           class="filter-btn {{ $filter === 'high' ? 'active' : '' }}">High Priority</a>
    </div>

    <div class="todos-container" id="todosContainer">
        @forelse($todos as $todo)
            @include('todos.partials.todo-item', ['todo' => $todo])
        @empty
            <div class="empty-state">
                <i class="fas fa-clipboard-list"></i>
                <h3>{{ $filter === 'all' ? 'No tasks yet' : "No {$filter} tasks" }}</h3>
                <p>{{ $filter === 'all' ? 'Add your first task above to get started!' : "No tasks match the {$filter} filter." }}</p>
            </div>
        @endforelse
    </div>

    <div class="stats">
        <div class="stat-card">
            <div class="stat-number">{{ $stats['total'] }}</div>
            <div class="stat-label">Total Tasks</div>
        </div>
        <div class="stat-card">
            <div class="stat-number">{{ $stats['completed'] }}</div>
            <div class="stat-label">Completed</div>
        </div>
        <div class="stat-card">
            <div class="stat-number">{{ $stats['active'] }}</div>
            <div class="stat-label">Active</div>
        </div>
        <div class="stat-card">
            <div class="stat-number">{{ $stats['completion_rate'] }}%</div>
            <div class="stat-label">Completion Rate</div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    // Add new todo
    document.getElementById('todoForm').addEventListener('submit', async function(e) {
        e.preventDefault();

        const formData = new FormData(this);
        const submitBtn = this.querySelector('.add-btn');

        setLoading(submitBtn);

        try {
            const response = await axios.post('{{ route("todos.store") }}', {
                title: formData.get('title'),
                description: formData.get('description'),
                priority: formData.get('priority')
            });

            if (response.data.success) {
                showNotification(response.data.message);
                this.reset();
                await refreshTodos();
            }
        } catch (error) {
            showNotification('Error creating task', 'error');
            console.error(error);
        } finally {
            setLoading(submitBtn, false);
        }
    });

    // Toggle todo completion
    async function toggleTodo(id) {
        const todoItem = document.querySelector(`[data-todo-id="${id}"]`);
        setLoading(todoItem);

        try {
            const response = await axios.patch(`/todos/${id}/toggle`);

            if (response.data.success) {
                showNotification(response.data.message);
                await refreshTodos();
            }
        } catch (error) {
            showNotification('Error updating task', 'error');
            console.error(error);
        } finally {
            setLoading(todoItem, false);
        }
    }

    // Delete todo
    async function deleteTodo(id) {
        if (!confirm('Are you sure you want to delete this task?')) {
            return;
        }

        const todoItem = document.querySelector(`[data-todo-id="${id}"]`);
        setLoading(todoItem);

        try {
            const response = await axios.delete(`/todos/${id}`);

            if (response.data.success) {
                showNotification(response.data.message);
                todoItem.style.animation = 'slideOut 0.3s ease-in forwards';
                setTimeout(async () => {
                    await refreshTodos();
                }, 300);
            }
        } catch (error) {
            showNotification('Error deleting task', 'error');
            console.error(error);
            setLoading(todoItem, false);
        }
    }

    // Refresh todos and stats
    async function refreshTodos() {
        try {
            const currentFilter = new URLSearchParams(window.location.search).get('filter') || 'all';
            const response = await axios.get(`{{ route("todos.index") }}?filter=${currentFilter}`, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });

            if (response.data) {
                updateTodosContainer(response.data.todos);
                updateStats(response.data.stats);
            }
        } catch (error) {
            console.error('Error refreshing todos:', error);
        }
    }

    // Update todos container
    function updateTodosContainer(todos) {
        const container = document.getElementById('todosContainer');

        if (todos.length === 0) {
            const currentFilter = new URLSearchParams(window.location.search).get('filter') || 'all';
            container.innerHTML = `
                <div class="empty-state">
                    <i class="fas fa-clipboard-list"></i>
                    <h3>${currentFilter === 'all' ? 'No tasks yet' : `No ${currentFilter} tasks`}</h3>
                    <p>${currentFilter === 'all' ? 'Add your first task above to get started!' : `No tasks match the ${currentFilter} filter.`}</p>
                </div>
            `;
        } else {
            container.innerHTML = todos.map(todo => createTodoItemHTML(todo)).join('');
        }
    }

    // Create todo item HTML
    function createTodoItemHTML(todo) {
        const createdAt = new Date(todo.created_at).toLocaleDateString();

        return `
            <div class="todo-item ${todo.completed ? 'completed' : ''}" data-todo-id="${todo.id}">
                <div class="todo-checkbox ${todo.completed ? 'checked' : ''}" onclick="toggleTodo(${todo.id})">
                    <i class="fas fa-check check-icon"></i>
                </div>
                <div class="todo-content">
                    <div class="todo-text">${todo.title}</div>
                    ${todo.description ? `<div class="todo-description">${todo.description}</div>` : ''}
                    <div class="todo-meta">
                        <span class="priority-badge priority-${todo.priority}">${todo.priority} priority</span>
                        <span><i class="fas fa-clock"></i> ${createdAt}</span>
                    </div>
                </div>
                <div class="todo-actions">
                    <button class="action-btn delete-btn" onclick="deleteTodo(${todo.id})" title="Delete task">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
            </div>
        `;
    }

    // Update stats
    function updateStats(stats) {
        document.querySelector('.stats .stat-card:nth-child(1) .stat-number').textContent = stats.total;
        document.querySelector('.stats .stat-card:nth-child(2) .stat-number').textContent = stats.completed;
        document.querySelector('.stats .stat-card:nth-child(3) .stat-number').textContent = stats.active;
        document.querySelector('.stats .stat-card:nth-child(4) .stat-number').textContent = stats.completion_rate + '%';
    }

    // Add CSS for exit animation
    const style = document.createElement('style');
    style.textContent = `
        @keyframes slideOut {
            from {
                opacity: 1;
                transform: translateX(0);
            }
            to {
                opacity: 0;
                transform: translateX(-100%);
            }
        }
    `;
    document.head.appendChild(style);
</script>
@endsection
