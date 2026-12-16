<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $r)
    {
        return view('dashboard', ['s' => $this->data($r->user())]);
    }

    /** Polled every 30 seconds by the dashboard for near real-time numbers. */
    public function stats(Request $r)
    {
        return response()->json($this->data($r->user()));
    }

    private function data(User $u): array
    {
        $by = Task::visibleTo($u)->selectRaw('status, count(*) as c')->groupBy('status')->pluck('c', 'status');

        $team = [];
        if ($u->isManager()) {
            $team = User::whereIn('role', ['employee', 'manager'])->where('is_active', true)
                ->withCount([
                    'tasks as assigned',
                    'tasks as completed' => fn ($q) => $q->where('status', 'completed'),
                    'tasks as overdue' => fn ($q) => $q->overdue(),
                ])
                ->orderBy('name')->get()
                ->map(fn ($x) => [
                    'name' => $x->name,
                    'assigned' => (int) $x->assigned,
                    'completed' => (int) $x->completed,
                    'overdue' => (int) $x->overdue,
                    'rate' => $x->assigned ? (int) round($x->completed / $x->assigned * 100) : 0,
                ])->all();
        }

        return [
            'total' => (int) $by->sum(),
            'todo' => (int) ($by['todo'] ?? 0),
            'in_progress' => (int) ($by['in_progress'] ?? 0),
            'pending_review' => (int) ($by['pending_review'] ?? 0),
            'completed' => (int) ($by['completed'] ?? 0),
            'overdue' => Task::visibleTo($u)->overdue()->count(),
            'team' => $team,
            'updated' => now()->format('H:i:s'),
        ];
    }
}
