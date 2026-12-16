<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index(Request $r)
    {
        return view('notifications.index', ['items' => $r->user()->notifications()->paginate(20)]);
    }

    public function open(Request $r, string $id)
    {
        $n = $r->user()->notifications()->findOrFail($id);
        $n->markAsRead();

        return redirect()->route('tasks.show', $n->data['task_id']);
    }

    public function readAll(Request $r)
    {
        $r->user()->unreadNotifications->markAsRead();

        return back();
    }
}
