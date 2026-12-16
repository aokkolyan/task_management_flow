@extends('layouts.app')
@section('title', $task->exists ? 'Edit task' : 'New task')
@section('content')
@php $edit = $task->exists; @endphp
<h4 class="mb-3">{{ $edit ? 'Edit task' : 'New task' }}</h4>
<form method="POST" enctype="multipart/form-data" action="{{ $edit ? route('tasks.update', $task) : route('tasks.store') }}" class="card"><div class="card-body">
  @csrf @if($edit) @method('PUT') @endif
  <div class="row g-3">
    <div class="col-12"><label class="form-label">Title</label><input name="title" class="form-control" maxlength="150" required value="{{ old('title', $task->title) }}"></div>
    <div class="col-12"><label class="form-label">Description</label><textarea name="description" rows="3" class="form-control" maxlength="5000">{{ old('description', $task->description) }}</textarea></div>

    <div class="col-md-4"><label class="form-label">Category</label>
      <select name="category_id" class="form-select"><option value="">—</option>@foreach($categories as $c)<option value="{{ $c->id }}" @selected(old('category_id', $task->category_id) == $c->id)>{{ $c->name }}</option>@endforeach</select></div>
    <div class="col-md-4"><label class="form-label">Priority</label>
      <select name="priority" class="form-select">@foreach(App\Models\Task::PRIORITIES as $p)<option value="{{ $p }}" @selected(old('priority', $task->priority) == $p)>{{ ucfirst($p) }}</option>@endforeach</select></div>
    <div class="col-md-4"><label class="form-label">Department</label>
      <select name="department_id" class="form-select"><option value="">— from the person —</option>@foreach($departments as $d)<option value="{{ $d->id }}" @selected(old('department_id', $task->department_id) == $d->id)>{{ $d->name }}</option>@endforeach</select></div>

    <div class="col-md-6"><label class="form-label">Assign to person</label>
      <div class="input-group">
        <select name="assigned_to" id="assignee" class="form-select"><option value="">— department only —</option>
          @foreach($people as $p)<option value="{{ $p->id }}" @selected(old('assigned_to', $task->assigned_to) == $p->id)>{{ $p->name }} ({{ $p->department->name ?? '-' }})</option>@endforeach
        </select>
        <button type="button" class="btn btn-outline-primary" data-bs-toggle="modal" data-bs-target="#newPerson">+ New person</button>
      </div></div>
    <div class="col-md-6"><label class="form-label">Attachments</label><input type="file" name="attachments[]" multiple class="form-control"></div>
    <div class="col-md-6"><label class="form-label">Start date</label><input type="date" name="start_date" class="form-control" required value="{{ old('start_date', $task->start_date?->format('Y-m-d')) }}"></div>
    <div class="col-md-6"><label class="form-label">Deadline</label><input type="date" name="due_date" class="form-control" required value="{{ old('due_date', $task->due_date?->format('Y-m-d')) }}"></div>
  </div>
  <div class="mt-4 d-flex gap-2"><button class="btn btn-primary">{{ $edit ? 'Save changes' : 'Create task' }}</button><a href="{{ $edit ? route('tasks.show', $task) : route('tasks.index') }}" class="btn btn-outline-secondary">Cancel</a></div>
</div></form>

<div class="modal fade" id="newPerson" tabindex="-1"><div class="modal-dialog"><div class="modal-content">
  <div class="modal-header"><h5 class="modal-title">New person</h5><button class="btn-close" data-bs-dismiss="modal"></button></div>
  <div class="modal-body">
    <div id="npErr" class="alert alert-danger d-none py-2"></div>
    <label class="form-label">Full name</label><input id="npName" class="form-control mb-2" maxlength="60">
    <label class="form-label">Email (used to log in)</label><input id="npEmail" type="email" class="form-control mb-2">
    <label class="form-label">Department</label>
    <select id="npDept" class="form-select"><option value="">—</option>@foreach($departments as $d)<option value="{{ $d->id }}">{{ $d->name }}</option>@endforeach</select>
    <div id="npOk" class="alert alert-success d-none mt-3 py-2"></div>
  </div>
  <div class="modal-footer"><button class="btn btn-primary" id="npSave">Add and select</button></div>
</div></div></div>
@endsection

@push('scripts')
<script>
$('#npSave').on('click', function(){
  $('#npErr').addClass('d-none');
  $.post("{{ route('users.quick') }}", {name:$('#npName').val(), email:$('#npEmail').val(), department_id:$('#npDept').val()})
   .done(r => {
     $('#assignee').append(new Option(r.label, r.id, true, true));
     $('#npOk').removeClass('d-none').text('Added. Temporary password: ' + r.password + ' (share it with the person; shown once).');
     $('#npName,#npEmail').val('');
   })
   .fail(x => {
     const e = x.responseJSON && x.responseJSON.errors ? Object.values(x.responseJSON.errors).flat().join(' ') : 'Could not add the person.';
     $('#npErr').removeClass('d-none').text(e);
   });
});
</script>
@endpush
