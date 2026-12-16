@extends('layouts.app')
@section('title', $task->title)
@section('content')
@php
$u = auth()->user();
$pc = ['high'=>'danger','medium'=>'warning','low'=>'secondary'];
$sc = ['todo'=>'secondary','in_progress'=>'info','pending_review'=>'primary','completed'=>'success'];
$canProgress = $u->can('progress', $task) && ! ($task->status === 'completed' && ! $u->isManager());
$statuses = $u->isManager() ? App\Models\Task::STATUSES : Arr::except(App\Models\Task::STATUSES, ['completed']);
@endphp
<div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-3">
  <div>
    <h4 class="mb-1">{{ $task->title }}</h4>
    <span class="badge text-bg-{{ $sc[$task->status] }}">{{ App\Models\Task::STATUSES[$task->status] }}</span>
    <span class="badge text-bg-{{ $pc[$task->priority] }}">{{ $task->priority }}</span>
    @if($task->is_overdue)<span class="badge text-bg-danger">overdue</span>@endif
  </div>
  <div class="d-flex gap-2">
    @can('update', $task)<a href="{{ route('tasks.edit', $task) }}" class="btn btn-outline-secondary btn-sm">Edit</a>@endcan
    @can('delete', $task)<form method="POST" action="{{ route('tasks.destroy', $task) }}" onsubmit="return confirm('Delete this task?')">@csrf @method('DELETE')<button class="btn btn-outline-danger btn-sm">Delete</button></form>@endcan
    <a href="{{ route('tasks.index') }}" class="btn btn-outline-dark btn-sm">Back</a>
  </div>
</div>

<div class="row g-3">
<div class="col-lg-7">
  <div class="card mb-3"><div class="card-body">
    <p class="text-muted">{{ $task->description ?: 'No description.' }}</p>
    <div class="row small">
      <div class="col-6 mb-2"><b>Assigned to:</b> {{ $task->assignee->name ?? 'Department' }}</div>
      <div class="col-6 mb-2"><b>Department:</b> {{ $task->department->name ?? '-' }}</div>
      <div class="col-6 mb-2"><b>Category:</b> {{ $task->category->name ?? '-' }}</div>
      <div class="col-6 mb-2"><b>Created by:</b> {{ $task->creator->name ?? '-' }}</div>
      <div class="col-6"><b>Start:</b> {{ $task->start_date->format('Y-m-d') }}</div>
      <div class="col-6"><b>Deadline:</b> {{ $task->due_date->format('Y-m-d') }}</div>
    </div>
    <div class="progress mt-3" style="height:10px"><div class="progress-bar" style="width:{{ $task->progress }}%"></div></div><small>{{ $task->progress }}% complete</small>
  </div></div>

  @if($canProgress)
  <div class="card mb-3"><div class="card-body"><h6>Update progress</h6>
    <form method="POST" action="{{ route('tasks.progress', $task) }}">@csrf @method('PATCH')
      <div class="row g-2">
        <div class="col-md-5"><select name="status" class="form-select">@foreach($statuses as $k=>$v)<option value="{{ $k }}" @selected($task->status==$k)>{{ $v }}</option>@endforeach</select></div>
        <div class="col-md-7"><input type="range" name="progress" min="0" max="100" step="5" value="{{ $task->progress }}" class="form-range" oninput="pv.value=this.value+'%'"><output id="pv">{{ $task->progress }}%</output></div>
        <div class="col-12"><input name="note" maxlength="500" class="form-control" placeholder="Progress note (optional)"></div>
      </div>
      <p class="small text-muted mt-2 mb-2">Choose "Pending review" to submit finished work for manager approval.</p>
      <button class="btn btn-primary btn-sm">Save progress</button>
    </form>
  </div></div>
  @endif

  @if($u->isManager() && $task->status === 'pending_review')
  <div class="card mb-3 border-primary"><div class="card-body"><h6>Waiting for approval</h6>
    <form method="POST" action="{{ route('tasks.approve', $task) }}" class="d-inline">@csrf<button class="btn btn-success btn-sm">Approve</button></form>
    <form method="POST" action="{{ route('tasks.reject', $task) }}" class="d-flex gap-2 mt-2">@csrf
      <input name="note" class="form-control form-control-sm" placeholder="Reason for sending back" required maxlength="500"><button class="btn btn-outline-danger btn-sm text-nowrap">Send back</button></form>
  </div></div>
  @endif

  <div class="card"><div class="card-body"><h6>Discussion</h6>
    <form method="POST" action="{{ route('tasks.comments.store', $task) }}" class="d-flex gap-2 mb-3">@csrf
      <input name="body" class="form-control" maxlength="2000" placeholder="Write a comment. Use @Name to mention someone" required><button class="btn btn-primary">Post</button></form>
    @forelse($task->comments as $c)
      <div class="border-bottom py-2"><b>{{ $c->user->name ?? 'Deleted user' }}</b> <small class="text-muted">{{ $c->created_at->diffForHumans() }}</small>
        <div>{!! preg_replace('/@(\p{L}[\p{L}\p{N}_]*)/u', '<b class="text-primary">@$1</b>', e($c->body)) !!}</div></div>
    @empty <p class="text-muted small mb-0">No comments yet.</p> @endforelse
  </div></div>
</div>

<div class="col-lg-5">
  <div class="card mb-3"><div class="card-body"><h6>Attachments</h6>
    @foreach($task->attachments as $a)
      <div class="d-flex justify-content-between align-items-center border-bottom py-1">
        <a href="{{ route('attachments.download', $a) }}" class="text-decoration-none">{{ $a->original_name }}</a>
        <span class="small text-muted">{{ number_format($a->size / 1024, 0) }} KB
          @if($u->isManager() || $a->user_id === $u->id)
          <form method="POST" action="{{ route('attachments.destroy', $a) }}" class="d-inline" onsubmit="return confirm('Remove this file?')">@csrf @method('DELETE')<button class="btn btn-link btn-sm text-danger p-0 ms-2">remove</button></form>@endif
        </span></div>
    @endforeach
    @if($task->attachments->isEmpty())<p class="text-muted small">No files yet.</p>@endif
    @can('progress', $task)
    <form method="POST" action="{{ route('tasks.attachments.store', $task) }}" enctype="multipart/form-data" class="d-flex gap-2 mt-2">@csrf
      <input type="file" name="files[]" multiple class="form-control form-control-sm" required><button class="btn btn-outline-primary btn-sm">Upload</button></form>
    @endcan
  </div></div>

  <div class="card"><div class="card-body"><h6>Activity</h6>
    @foreach($task->activities as $a)
      <div class="border-bottom py-1 small"><b>{{ $a->user->name ?? 'System' }}</b> {{ $a->action }}@if($a->note): <span class="text-muted">{{ $a->note }}</span>@endif<br><span class="text-muted">{{ $a->created_at->format('Y-m-d H:i') }}</span></div>
    @endforeach
  </div></div>
</div>
</div>
@endsection
