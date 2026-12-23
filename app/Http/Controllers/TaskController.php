<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreTaskRequest;
use App\Http\Requests\UpdateTaskRequest;
use App\Models\Project;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TaskController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $selectedProject = request()->query('project_id', 'all');

        $query = Task::with('project');

        if ($selectedProject === 'unassigned') {
            $query->whereNull('project_id');
        } elseif ($selectedProject !== 'all') {
            abort_unless(is_string($selectedProject) && ctype_digit($selectedProject) && Project::whereKey($selectedProject)->exists(),404);
            $query->where('project_id', $selectedProject);
        }

        $tasks = $query->orderBy('priority')->orderBy('id')->get();

        $projects = Project::orderBy('name')->get();

        return view('tasks.index', compact('tasks','projects','selectedProject'));
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreTaskRequest $request)
    {
        DB::transaction(function () use ($request) {
            $data = $request->validated();

            $query = Task::query();

            if($data['project_id'] ?? null){
                $query->where('project_id', $data['project_id']);
            } else {
                $query->whereNull('project_id');
            }

            $nextPriority = ((int) $query->max('priority')) + 1;

            Task::create([
                'name' => $data['name'],
                'project_id'=> $data['project_id'] ?? null,
                'priority' => $nextPriority
            ]);
        });

        return redirect()->route('tasks.index')->with('success', 'Task created successfully.');
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateTaskRequest $request, Task $task)
    {
        DB::transaction(function () use ($request, $task) {
            $data = $request->validated();

            $oldProjectId = $task->project_id;
            $newProjectId = $data['project_id'] ?? null;

            if ($oldProjectId != $newProjectId) {
                $task->priority = $this->nextPriority($newProjectId);
            }

            $task->update([
                'name' => $data['name'],
                'project_id' => $newProjectId,
                'priority' => $task->priority,
            ]);

            if ($oldProjectId != $newProjectId) {
                $this->reorderTasks($oldProjectId);
            }
        });

        return redirect()->route('tasks.index')->with('success', 'Task updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        DB::transaction(function () use ($task){
            $projectId = $task->project_id;

            $task->delete();

            $this->reorderTasks($projectId);
        });

        return redirect()->route('tasks.index')->with('success', 'Task deleted successfully.');
    }

    private function nextPriority(?int $projectId): int
    {
        $query = Task::query();

        $projectId === null ? $query->whereNull('project_id') : $query->where('project_id', $projectId);

        return ((int) $query->max('priority')) + 1;
    }

    private function reorderTasks(?int $projectId): void
    {
        $query = Task::query();

        $projectId === null ? $query->whereNull('project_id') : $query->where('project_id', $projectId);

        $tasks = $query->orderBy('priority')->orderBy('id')->get();

        foreach ($tasks as $index => $task) {
            $task->update([
                'priority' => $index + 1,
            ]);
        }
    }


    public function reorder(Request $request)
    {
        $data = $request->validate([
            'project_id' => ['present', 'nullable', 'integer', 'exists:projects,id'],
            'task_ids' => ['required', 'array', 'min:1'],
            'task_ids.*' => ['required', 'integer', 'distinct', 'exists:tasks,id'],
        ]);

        DB::transaction(function () use ($data) {
            $query = Task::query();

            if ($data['project_id'] === null) {
                $query->whereNull('project_id');
            } else {
                $query->where('project_id', $data['project_id']);
            }

            $tasks = $query->whereIn('id', $data['task_ids'])->lockForUpdate()->get()->keyBy('id');

            $orderedIds = array_map('intval', $data['task_ids']);

            if ($tasks->count() !== count($orderedIds)) {
                abort(422, 'Invalid task ordering.');
            }

            foreach ($orderedIds as $index => $taskId) {
                $tasks->get($taskId)->update([
                    'priority' => $index + 1,
                ]);
            }
        });

        return response()->json(['success' => true,'message' => 'Task order updated successfully.',]);
    }

}
