<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Task Manager')</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css"
          rel="stylesheet">

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <style>
        body {
            background: #f5f7fb;
            color: #243047;
            font-family: Inter, system-ui, sans-serif;
        }

        .navbar {
            background: #ffffff;
            border-bottom: 1px solid #e8edf4;
        }

        .navbar-brand {
            font-weight: 700;
            color: #3446a8;
        }

        .main-container {
            max-width: 1100px;
        }

        .app-card {
            background: #fff;
            border: 1px solid #e9edf4;
            border-radius: 14px;
            padding: 22px;
            box-shadow: 0 3px 15px rgba(25, 40, 70, .04);
        }

        .task-item {
            background: #fff;
            border: 1px solid #e9edf4;
            border-radius: 10px;
            padding: 15px;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 14px;
        }

        .task-item:hover {
            border-color: #b9c4f2;
        }

        .drag-handle {
            cursor: grab;
            color: #9aa5b5;
            font-size: 20px;
        }

        .priority-badge {
            background: #eef1ff;
            color: #4658b8;
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
        }

        .btn-primary {
            background: #4c5ed7;
            border-color: #4c5ed7;
        }

        .btn-primary:hover {
            background: #394bbf;
            border-color: #394bbf;
        }

        .task-ghost {
            opacity: .35;
        }

        .task-drag {
            opacity: 1;
            box-shadow: 0 8px 25px rgba(0,0,0,.12);
        }

        @media(max-width: 576px) {
            .task-item {
                flex-wrap: wrap;
            }
        }
    </style>

    @stack('styles')
</head>

<body>

<nav class="navbar navbar-expand-lg">
    <div class="container main-container">
        <a class="navbar-brand" href="{{ route('tasks.index') }}">
            <i class="bi bi-check2-square me-2"></i>
            Task Manager
        </a>

        <div class="d-flex gap-3">
            <a href="{{ route('tasks.index') }}"
               class="btn btn-sm btn-outline-primary">
                Tasks
            </a>

            <a href="{{ route('projects.index') }}"
               class="btn btn-sm btn-outline-primary">
                Projects
            </a>
        </div>
    </div>
</nav>

<main class="container main-container py-4">

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @yield('content')

</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

@stack('scripts')

</body>
</html>
