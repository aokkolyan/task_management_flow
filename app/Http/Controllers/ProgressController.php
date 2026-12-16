<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\Task;
use App\Notifications\TaskAlert;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class ProgressController extends Controller
{
    public function update(Request $r, Task $task)
    {
        Gate::authorize('progress', $task);
        $u = $r->user();

        if ($task->status === 'completed' && ! $u->isManager()) {
            abort(403, 'Completed tasks can only be changed by a manager.');
        }

        // Employees can never mark work as completed; they submit it for review.
        $allowed = $u->isManager() ? array_keys(Task::STATUSES) : ['todo', 'in_progress', 'pending_review'];
        $d = $r->validate([
            'status' => ['required', Rule::in($allowed)],
            'progress' => 'required|integer|between:0,100',
            'note' => 'nullable|string|max:500',
        ]);

        $progress = in_array($d['status'], ['pending_review', 'completed'], true) ? 100 : (int) $d['progress'];
        $task->update([
            'status' => $d['status'],
            'progress' => $progress,
            'completed_at' => $d['status'] === 'completed' ? now() : null,
        ]);
        $task->logActivity(
            'Status: ' . Task::STATUSES[$d['status']] . " ({$progress}%)",
            $d['note'] ?? null
        );

        if ($d['status'] === 'pending_review' && $task->creator && $task->creator->id !== $u->id) {
            rescue(fn () => $task->creator->notify(new TaskAlert($task, $u->name . ' submitted work for approval', true)));
        }

        return back()->with('ok', 'Progress updated.');
    }

    public function approve(Request $r, Task $task)
    {
        Gate::authorize('update', $task);
        $task->update(['status' => 'completed', 'progress' => 100, 'completed_at' => now()]);
        $task->logActivity('Approved by ' . $r->user()->name);
        AuditLog::record("Approved task #{$task->id}");
        if ($task->assignee) {
            rescue(fn () => $task->assignee->notify(new TaskAlert($task, 'Your work was approved', false)));
        }

        return back()->with('ok', 'Task approved and completed.');
    }

    public function reject(Request $r, Task $task)
    {
        Gate::authorize('update', $task);
        $d = $r->validate(['note' => 'required|string|max:500']);
        $task->update(['status' => 'in_progress', 'progress' => min($task->progress, 90), 'completed_at' => null]);
        $task->logActivity('Sent back for changes', $d['note']);
        if ($task->assignee) {
            rescue(fn () => $task->assignee->notify(new TaskAlert($task, 'Work was sent back: ' . $d['note'], true)));
        }

        return back()->with('ok', 'Task sent back to the employee.');
    }
}
