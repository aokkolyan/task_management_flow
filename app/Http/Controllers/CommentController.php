<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\User;
use App\Notifications\TaskAlert;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class CommentController extends Controller
{
    public function store(Request $r, Task $task)
    {
        Gate::authorize('progress', $task);
        $d = $r->validate(['body' => 'required|string|max:2000']);

        $task->comments()->create(['user_id' => $r->user()->id, 'body' => $d['body']]);
        $task->logActivity('Comment added');

        // @Name mentions notify the matching colleague (first-name match).
        preg_match_all('/@(\p{L}[\p{L}\p{N}_]*)/u', $d['body'], $m);
        foreach (array_unique($m[1]) as $name) {
            $user = User::where('is_active', true)->where('name', 'like', $name . '%')->first();
            if ($user && $user->id !== $r->user()->id) {
                rescue(fn () => $user->notify(new TaskAlert($task, $r->user()->name . ' mentioned you in a comment', false)));
            }
        }

        return back()->with('ok', 'Comment posted.');
    }
}
