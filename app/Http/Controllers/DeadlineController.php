<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DeadlineController extends Controller
{
    public function index(Request $r)
    {
        $r->validate(['date' => 'nullable|date']);
        $u = $r->user();
        $day = Carbon::parse($r->query('date', today()->toDateString()));

        $open = fn () => Task::with('assignee')->visibleTo($u)->where('status', '!=', 'completed');

        return view('deadlines.index', [
            'day' => $day,
            'daily' => Task::with('assignee')->visibleTo($u)->whereDate('due_date', $day)->get(),
            'overdue' => $open()->overdue()->get(),
            'soon' => $open()->whereBetween('due_date', [today()->toDateString(), today()->addDays(2)->toDateString()])->get(),
            'review' => $u->isManager()
                ? Task::with('assignee')->where('status', 'pending_review')->get()
                : collect(),
        ]);
    }

    public function events(Request $r)
    {
        return Task::visibleTo($r->user())->get()->map(fn ($t) => [
            'id' => $t->id,
            'title' => $t->title,
            'start' => $t->due_date->toDateString(),
            'url' => route('tasks.show', $t),
            'color' => $t->status === 'completed' ? '#2f8f4e' : ($t->is_overdue ? '#c23b3b' : ($t->priority === 'high' ? '#c98a0b' : '#0d6e78')),
        ]);
    }
}
