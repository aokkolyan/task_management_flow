<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\TaskAttachment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;

class TaskAttachmentController extends Controller
{
    public function store(Request $r, Task $task)
    {
        Gate::authorize('progress', $task);
        $r->validate(['files' => 'required|array', 'files.*' => 'file|max:10240|mimes:pdf,doc,docx,xls,xlsx,png,jpg,jpeg']);

        foreach ($r->file('files') as $f) {
            $size = $f->getSize();
            $task->attachments()->create([
                'user_id' => $r->user()->id,
                'original_name' => $f->getClientOriginalName(),
                'path' => $f->store('task-attachments', 'public'),
                'size' => $size,
            ]);
        }
        $task->logActivity('Attachment added');

        return back()->with('ok', 'File uploaded.');
    }

    public function download(TaskAttachment $attachment)
    {
        Gate::authorize('view', $attachment->task);

        return Storage::disk('public')->download($attachment->path, $attachment->original_name);
    }

    public function destroy(Request $r, TaskAttachment $attachment)
    {
        if (! $r->user()->isManager() && $attachment->user_id !== $r->user()->id) {
            abort(403);
        }
        Storage::disk('public')->delete($attachment->path);
        $attachment->delete();

        return back()->with('ok', 'Attachment removed.');
    }
}
