@extends('layouts.app')
@section('title', 'Progress')
@section('content')
@php $pc = ['high'=>'danger','medium'=>'warning','low'=>'secondary']; $col = ['todo'=>'#5d7079','in_progress'=>'#0d6e78','pending_review'=>'#7a5bc4','completed'=>'#2f8f4e']; @endphp
<h4 class="mb-3">Progress <small class="text-muted fs-6">ការតាមដានវឌ្ឍនភាព</small></h4>
<div class="row g-3">
@foreach(App\Models\Task::STATUSES as $k => $label)
  @php $items = $cols[$k] ?? collect(); @endphp
  <div class="col-md-6 col-xl-3">
    <h6 class="d-flex justify-content-between" style="color:{{ $col[$k] }}">{{ $label }} <span class="badge text-bg-light border">{{ $items->count() }}</span></h6>
    @forelse($items as $t)
      <a href="{{ route('tasks.show', $t) }}" class="card mb-2 text-decoration-none text-body"><div class="card-body p-2">
        <div class="fw-medium mb-1">{{ $t->title }}</div>
        <div class="progress mb-1" style="height:6px"><div class="progress-bar" style="width:{{ $t->progress }}%"></div></div>
        <div class="d-flex justify-content-between small text-muted"><span>{{ $t->assignee->name ?? 'Dept' }} · {{ $t->progress }}%</span><span class="badge text-bg-{{ $pc[$t->priority] }}">{{ $t->priority }}</span></div>
        <div class="small {{ $t->is_overdue ? 'text-danger' : 'text-muted' }}">Due {{ $t->due_date->format('Y-m-d') }}</div>
      </div></a>
    @empty <p class="small text-muted">Nothing here yet.</p> @endforelse
  </div>
@endforeach
</div>
@endsection
