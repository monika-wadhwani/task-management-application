
@extends('layouts.app')

@section('title', 'Projects')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <div>
        <h3 class="fw-bold mb-1">Projects</h3>
        <p class="text-secondary mb-0">Manage your projects and tasks.</p>
    </div>

    <button class="btn btn-primary" data-bs-toggle="modal"
            data-bs-target="#addProjectModal">
        <i class="bi bi-plus-lg me-1"></i> Add Project
    </button>
</div>

<div class="row g-3">

    @forelse($projects as $project)

        <div class="col-md-6 col-lg-4">
            <div class="app-card h-100">

                <div class="d-flex justify-content-between">
                    <div class="rounded-3 bg-primary-subtle p-3 mb-3">
                        <i class="bi bi-folder2-open fs-4 text-primary"></i>
                    </div>

                    <form action="{{ route('projects.destroy', $project) }}" method="POST" onsubmit="return confirm('Delete this project? Its tasks will remain unassigned.')">
                        @csrf @method('DELETE')

                        <button class="btn btn-sm btn-outline-danger">
                            <i class="bi bi-trash"></i>
                        </button>
                    </form>
                </div>

                <h5 class="fw-bold">{{ $project->name }}</h5>

                <p class="text-secondary small mb-3">
                    {{ $project->tasks_count }}
                    {{ Str::plural('task', $project->tasks_count) }}
                </p>

                <a href="{{ route('tasks.index', ['project_id' => $project->id]) }}" class="btn btn-sm btn-outline-primary">
                    View Tasks <i class="bi bi-arrow-right ms-1"></i>
                </a>

            </div>
        </div>

    @empty
        <div class="col-12">
            <div class="app-card text-center py-5">
                <i class="bi bi-folder-x fs-1 text-secondary"></i>
                <h5 class="mt-3">No projects yet</h5>
                <p class="text-secondary">Create your first project.</p>
            </div>
        </div>
    @endforelse

</div>

<!-- Add Project Modal -->
<div class="modal fade" id="addProjectModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">

            <form action="{{ route('projects.store') }}" method="POST">
                @csrf

                <div class="modal-header">
                    <h5 class="modal-title">Create Project</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>

                <div class="modal-body">
                    <label class="form-label">Project Name</label>

                    <input type="text" name="name" class="form-control" placeholder="Enter project name" required>
                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">
                        Cancel
                    </button>

                    <button class="btn btn-primary">Create Project</button>
                </div>

            </form>
        </div>
    </div>
</div>

@endsection
