<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Category;
use App\Models\Department;
use App\Models\Task;
use App\Models\User;
use App\Notifications\TaskAlert;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Gate;

class TaskController extends Controller
{
    public function index(Request $r)
    {
        Gate::authorize('viewAny', Task::class);

        $tasks = Task::with(['assignee', 'category'])->visibleTo($r->user())
            ->when($r->status, fn ($q, $v) => $q->where('status', $v))
            ->when($r->assignee, fn ($q, $v) => $q->where('assigned_to', $v))
            ->when($r->priority, fn ($q, $v) => $q->where('priority', $v))
            ->when($r->q, fn ($q, $v) => $q->where('title', 'like', "%{$v}%"))
            ->orderBy('due_date')->paginate(15)->withQueryString();

        return view('tasks.index', ['tasks' => $tasks, 'people' => User::where('is_active', true)->orderBy('name')->get()]);
    }

    public function board(Request $r)
    {
        $cols = Task::with('assignee')->visibleTo($r->user())->orderBy('due_date')->get()->groupBy('status');

        return view('tasks.board', ['cols' => $cols]);
    }

    public function create()
    {
        Gate::authorize('create', Task::class);
        $task = new Task(['priority' => 'medium', 'start_date' => today(), 'due_date' => today()->addWeek()]);

        return view('tasks.form', ['task' => $task] + $this->lookups());
    }

    public function store(Request $r)
    {
        Gate::authorize('create', Task::class);
        $data = $this->validated($r);

        $task = Task::create($data + ['created_by' => $r->user()->id]);
        $this->saveFiles($r, $task);
        $task->logActivity('Task created', 'Assigned to ' . ($task->assignee->name ?? 'department'));
        $this->notifyAssignee($task, 'You were assigned a new task: ' . $task->title);
        AuditLog::record("Created task #{$task->id}");

        return redirect()->route('tasks.show', $task)->with('ok', 'Task created.');
    }

    public function show(Task $task)
    {
        Gate::authorize('view', $task);
        $task->load(['assignee', 'creator', 'category', 'department', 'comments.user', 'attachments.user', 'activities.user']);

        return view('tasks.show', compact('task'));
    }

    public function edit(Task $task)
    {
        Gate::authorize('update', $task);

        return view('tasks.form', ['task' => $task] + $this->lookups());
    }

    public function update(Request $r, Task $task)
    {
        Gate::authorize('update', $task);
        $old = $task->assigned_to;

        $task->update($this->validated($r));
        $this->saveFiles($r, $task);
        $task->logActivity('Task edited');
        if ($task->assigned_to && $task->assigned_to !== $old) {
            $this->notifyAssignee($task->fresh('assignee'), 'You were assigned a task: ' . $task->title);
        }
        AuditLog::record("Edited task #{$task->id}");

        return redirect()->route('tasks.show', $task)->with('ok', 'Task updated.');
    }

    public function destroy(Task $task)
    {
        Gate::authorize('delete', $task);
        $task->delete(); // soft delete: can be restored from the database
        AuditLog::record("Deleted task #{$task->id} \"{$task->title}\"");

        return redirect()->route('tasks.index')->with('ok', 'Task deleted.');
    }

    private function lookups(): array
    {
        return [
            'people' => User::with('department')->where('is_active', true)->where('role', '!=', 'admin')->orderBy('name')->get(),
            'categories' => Category::orderBy('name')->get(),
            'departments' => Department::orderBy('name')->get(),
        ];
    }

    private function validated(Request $r): array
    {
        $d = $r->validate([
            'title' => 'required|string|min:3|max:150',
            'description' => 'nullable|string|max:5000',
            'category_id' => 'nullable|exists:categories,id',
            'department_id' => 'nullable|required_without:assigned_to|exists:departments,id',
            'assigned_to' => 'nullable|required_without:department_id|exists:users,id',
            'priority' => 'required|in:high,medium,low',
            'start_date' => 'required|date',
            'due_date' => 'required|date|after_or_equal:start_date',
            'attachments' => 'nullable|array',
            'attachments.*' => 'file|max:10240|mimes:pdf,doc,docx,xls,xlsx,png,jpg,jpeg',
        ]);
        $d = Arr::except($d, ['attachments']);

        if (! empty($d['assigned_to']) && empty($d['department_id'])) {
            $d['department_id'] = User::find($d['assigned_to'])?->department_id;
        }

        return $d;
    }

    private function saveFiles(Request $r, Task $task): void
    {
        foreach ($r->file('attachments', []) as $f) {
            $size = $f->getSize();
            $path = $f->store('task-attachments', 'public');
            $task->attachments()->create([
                'user_id' => $r->user()->id, 'original_name' => $f->getClientOriginalName(), 'path' => $path, 'size' => $size,
            ]);
        }
    }

    private function notifyAssignee(Task $t, string $msg): void
    {
        if ($t->assignee && $t->assignee->id !== auth()->id()) {
            rescue(fn () => $t->assignee->notify(new TaskAlert($t, $msg, true)));
        }
    }
}
