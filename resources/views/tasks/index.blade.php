@extends('layouts.app')
@section('title', 'Tasks')
@section('content')
@php $pc = ['high'=>'danger','medium'=>'warning','low'=>'secondary']; @endphp
<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
  <h4 class="mb-0">Tasks <small class="text-muted fs-6">ការបង្កើត និងចាត់ចែងការងារ</small></h4>
  @can('create', App\Models\Task::class)<a href="{{ route('tasks.create') }}" class="btn btn-primary">+ New task</a>@endcan
</div>

<form class="row g-2 mb-3" method="GET">
  <div class="col-md-4"><input name="q" value="{{ request('q') }}" class="form-control" placeholder="Search tasks"></div>
  <div class="col-6 col-md-2"><select name="status" class="form-select"><option value="">All statuses</option>@foreach(App\Models\Task::STATUSES as $k=>$v)<option value="{{ $k }}" @selected(request('status')==$k)>{{ $v }}</option>@endforeach</select></div>
  <div class="col-6 col-md-2"><select name="priority" class="form-select"><option value="">All priorities</option>@foreach(App\Models\Task::PRIORITIES as $p)<option @selected(request('priority')==$p)>{{ $p }}</option>@endforeach</select></div>
  @if(auth()->user()->isManager())
  <div class="col-md-2"><select name="assignee" class="form-select"><option value="">Anyone</option>@foreach($people as $p)<option value="{{ $p->id }}" @selected(request('assignee')==$p->id)>{{ $p->name }}</option>@endforeach</select></div>
  @endif
  <div class="col-md-2"><button class="btn btn-outline-secondary w-100">Filter</button></div>
</form>

<div class="card"><div class="table-responsive"><table class="table table-hover align-middle mb-0">
  <thead><tr><th>Task</th><th>Category</th><th>Assigned to</th><th>Priority</th><th>Deadline</th><th style="width:130px">Progress</th><th></th></tr></thead>
  <tbody>
  @forelse($tasks as $t)
    <tr>
      <td><a class="fw-medium text-decoration-none" href="{{ route('tasks.show', $t) }}">{{ $t->title }}</a><br><small class="text-muted">{{ App\Models\Task::STATUSES[$t->status] }}@if($t->is_overdue) · <span class="text-danger">overdue</span>@endif</small></td>
      <td>{{ $t->category->name ?? '-' }}</td>
      <td>{{ $t->assignee->name ?? 'Department' }}</td>
      <td><span class="badge text-bg-{{ $pc[$t->priority] }}">{{ $t->priority }}</span></td>
      <td class="{{ $t->is_overdue ? 'text-danger' : '' }}">{{ $t->due_date->format('Y-m-d') }}</td>
      <td><div class="progress" style="height:7px"><div class="progress-bar" style="width:{{ $t->progress }}%"></div></div><small>{{ $t->progress }}%</small></td>
      <td class="text-nowrap">
        @can('update', $t)<a href="{{ route('tasks.edit', $t) }}" class="btn btn-sm btn-outline-secondary">Edit</a>@endcan
        @can('delete', $t)
        <form method="POST" action="{{ route('tasks.destroy', $t) }}" class="d-inline" onsubmit="return confirm('Delete this task?')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Delete</button></form>
        @endcan
      </td>
    </tr>
  @empty
    <tr><td colspan="7" class="text-center text-muted py-4">No tasks found.</td></tr>
  @endforelse
  </tbody></table></div></div>
<div class="mt-3">{{ $tasks->links() }}</div>
@endsection
