
@extends('layouts.app')

@section('title', 'Task Dashboard')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-3">
    <div>
        <h3 class="fw-bold mb-1">My Tasks</h3>
        <p class="text-secondary mb-0">Organize your work and stay productive.</p>
    </div>

    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addTaskModal">
        <i class="bi bi-plus-lg me-1"></i> Add Task
    </button>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="app-card">
            <div class="text-secondary small">Total Tasks</div>
            <h3 class="fw-bold mb-0">{{ $tasks->count() }}</h3>
        </div>
    </div>

    <div class="col-md-4">
        <div class="app-card">
            <div class="text-secondary small">Projects</div>
            <h3 class="fw-bold mb-0">{{ $projects->count() }}</h3>
        </div>
    </div>

    <div class="col-md-4">
        <div class="app-card">
            <div class="text-secondary small">Unassigned Tasks</div>
            <h3 class="fw-bold mb-0">
                {{ $tasks->whereNull('project_id')->count() }}
            </h3>
        </div>
    </div>
</div>

<div class="app-card">

    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <h5 class="fw-bold mb-0">Task List</h5>

        <form method="GET" action="{{ route('tasks.index') }}">
            <select name="project_id" class="form-select" onchange="this.form.submit()">
                <option value="all" {{ $selectedProject === 'all' ? 'selected' : '' }}>
                    All Projects
                </option>

                <option value="unassigned" {{ $selectedProject === 'unassigned' ? 'selected' : '' }}>
                    Unassigned
                </option>

                @foreach($projects as $project)
                    <option value="{{ $project->id }}"
                        {{ (string) $selectedProject === (string) $project->id ? 'selected' : '' }}>
                        {{ $project->name }}
                    </option>
                @endforeach
            </select>
        </form>
    </div>

    @if($selectedProject === 'all')
        <div class="alert alert-info small">
            Select a specific project or Unassigned to reorder tasks using drag and drop.
        </div>
    @endif

    <div id="taskList" data-project-id="{{ $selectedProject === 'all' ? 'all' : $selectedProject }}">

        @forelse($tasks as $task)

            <div class="task-item" data-id="{{ $task->id }}">

                <i class="bi bi-grip-vertical drag-handle"></i>

                <div class="flex-grow-1">
                    <div class="fw-semibold">{{ $task->name }}</div>

                    <small class="text-secondary">
                        {{ $task->project?->name ?? 'Unassigned' }}
                    </small>
                </div>

                <span class="priority-badge">
                    Priority {{ $task->priority }}
                </span>

                <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#editTaskModal{{ $task->id }}">
                    <i class="bi bi-pencil"></i>
                </button>

                <form action="{{ route('tasks.destroy', $task) }}" method="POST" onsubmit="return confirm('Delete this task?')">
                    @csrf @method('DELETE')
                    <button class="btn btn-sm btn-outline-danger">
                        <i class="bi bi-trash"></i>
                    </button>
                </form>

            </div>

            <!-- Edit Task Modal -->
            <div class="modal fade" id="editTaskModal{{ $task->id }}"
                 tabindex="-1">
                <div class="modal-dialog">
                    <div class="modal-content">

                        <form action="{{ route('tasks.update', $task) }}" method="POST">
                            @csrf @method('PUT')

                            <div class="modal-header">
                                <h5 class="modal-title">Edit Task</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>

                            <div class="modal-body">

                                <label class="form-label">Task Name</label>

                                <input type="text" name="name"
                                       class="form-control mb-3"
                                       value="{{ $task->name }}" required>

                                <label class="form-label">Project</label>

                                <select name="project_id" class="form-select">
                                    <option value="">Unassigned</option>

                                    @foreach($projects as $project)
                                        <option value="{{ $project->id }}"
                                            {{ $task->project_id == $project->id ? 'selected' : '' }}>
                                            {{ $project->name }}
                                        </option>
                                    @endforeach
                                </select>

                            </div>

                            <div class="modal-footer">
                                <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                                    Cancel
                                </button>

                                <button class="btn btn-primary">
                                    Save Changes
                                </button>
                            </div>
                        </form>

                    </div>
                </div>
            </div>

        @empty
            <div class="text-center py-5">
                <i class="bi bi-clipboard-x fs-1 text-secondary"></i>
                <h6 class="mt-3">No tasks found</h6>
                <p class="text-secondary small">
                    Create your first task to get started.
                </p>
            </div>
        @endforelse

    </div>
</div>

<!-- Add Task Modal -->
<div class="modal fade" id="addTaskModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">

            <form action="{{ route('tasks.store') }}" method="POST">
                @csrf

                <div class="modal-header">
                    <h5 class="modal-title">Create New Task</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">

                    <label class="form-label">Task Name</label>

                    <input type="text" name="name" class="form-control mb-3" placeholder="Enter task name" required>

                    <label class="form-label">Select Project</label>

                    <select name="project_id" class="form-select">
                        <option value="">Unassigned</option>

                        @foreach($projects as $project)
                            <option value="{{ $project->id }}">
                                {{ $project->name }}
                            </option>
                        @endforeach
                    </select>

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                        Cancel
                    </button>

                    <button class="btn btn-primary">
                        Create Task
                    </button>
                </div>

            </form>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.6/Sortable.min.js"></script>

<script>
    const taskList = document.getElementById('taskList');

    if (taskList && taskList.dataset.projectId !== 'all') {
        new Sortable(taskList, {
            animation: 150,
            handle: '.drag-handle',
            ghostClass: 'task-ghost',
            dragClass: 'task-drag',

            onEnd: async function () {
                const taskIds = [...taskList.querySelectorAll('.task-item')]
                    .map(item => Number(item.dataset.id));

                const response = await fetch('{{ route("tasks.reorder") }}', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Accept': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        project_id: taskList.dataset.projectId === 'unassigned' ? null : Number(taskList.dataset.projectId),
                        task_ids: taskIds
                    })
                });

                if (!response.ok) {
                    alert('Unable to save task order. Please refresh the page.');
                    window.location.reload();
                    return;
                }

                window.location.reload();
            }
        });
    }
</script>
@endpush
