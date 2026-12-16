@extends('layouts.app')
@section('title', 'Users & Security')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
  <h4 class="mb-0">Users &amp; Security <small class="text-muted fs-6">សិទ្ធិ និងសុវត្ថិភាពប្រព័ន្ធ</small></h4>
  <div class="d-flex gap-2">
    <a href="{{ route('backup') }}" class="btn btn-outline-secondary">Download backup</a>
    <button class="btn btn-primary" id="addUser">+ Add user</button>
  </div>
</div>
<div class="row g-3">
<div class="col-lg-8"><div class="card"><div class="table-responsive"><table class="table align-middle mb-0">
  <thead><tr><th>Name</th><th>Email</th><th>Department</th><th>Role</th><th>Status</th><th></th></tr></thead><tbody>
  @foreach($users as $x)
    <tr><td>{{ $x->name }}</td><td>{{ $x->email }}</td><td>{{ $x->department->name ?? '-' }}</td><td><span class="badge text-bg-light border">{{ $x->role }}</span></td>
      <td>{!! $x->is_active ? '<span class="text-success">Active</span>' : '<span class="text-muted">Inactive</span>' !!}</td>
      <td class="text-nowrap">
        <button class="btn btn-sm btn-outline-secondary editUser" data-user='@json($x->only(['id','name','email','role','department_id','is_active']), JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP)'>Edit</button>
        @if($x->id !== auth()->id())
        <form method="POST" action="{{ route('users.destroy', $x) }}" class="d-inline" onsubmit="return confirm('Delete this user? Their tasks become unassigned.')">@csrf @method('DELETE')<button class="btn btn-sm btn-outline-danger">Delete</button></form>
        @endif
      </td></tr>
  @endforeach</tbody></table></div></div></div>

<div class="col-lg-4"><div class="card"><div class="card-body"><h6>Departments</h6>
  @foreach($departments as $d)
    <div class="d-flex justify-content-between border-bottom py-1">{{ $d->name }} <span class="text-muted small">{{ $d->users_count }} users
      <form method="POST" action="{{ route('departments.destroy', $d) }}" class="d-inline" onsubmit="return confirm('Delete department?')">@csrf @method('DELETE')<button class="btn btn-link btn-sm text-danger p-0 ms-2">delete</button></form></span></div>
  @endforeach
  <form method="POST" action="{{ route('departments.store') }}" class="d-flex gap-2 mt-3">@csrf<input name="name" class="form-control form-control-sm" placeholder="New department" required maxlength="80"><button class="btn btn-sm btn-outline-primary">Add</button></form>
</div></div></div>
</div>

<div class="modal fade" id="userModal" tabindex="-1"><div class="modal-dialog"><form method="POST" id="userForm" class="modal-content">@csrf
  <input type="hidden" name="_method" value="PUT" id="uMethod">
  <div class="modal-header"><h5 class="modal-title" id="uTitle">User</h5><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
  <div class="modal-body">
    <label class="form-label">Name</label><input name="name" id="uName" class="form-control mb-2" required minlength="3" maxlength="60">
    <label class="form-label">Email</label><input type="email" name="email" id="uEmail" class="form-control mb-2" required>
    <label class="form-label">Password <small class="text-muted" id="uPwHint"></small></label><input type="password" name="password" id="uPw" class="form-control mb-2" minlength="8" autocomplete="new-password">
    <div class="row"><div class="col-6"><label class="form-label">Role</label><select name="role" id="uRole" class="form-select">@foreach(App\Models\User::ROLES as $r)<option>{{ $r }}</option>@endforeach</select></div>
    <div class="col-6"><label class="form-label">Department</label><select name="department_id" id="uDept" class="form-select"><option value="">—</option>@foreach($departments as $d)<option value="{{ $d->id }}">{{ $d->name }}</option>@endforeach</select></div></div>
    <div class="form-check mt-3"><input type="checkbox" class="form-check-input" name="is_active" value="1" id="uActive" checked><label class="form-check-label" for="uActive">Active (can log in)</label></div>
  </div>
  <div class="modal-footer"><button class="btn btn-primary">Save</button></div>
</form></div></div>
@endsection

@push('scripts')
<script>
const modal = new bootstrap.Modal('#userModal');
$('#addUser').on('click', () => {
  $('#userForm').attr('action', "{{ route('users.store') }}").trigger('reset'); $('#uMethod').prop('disabled', true);
  $('#uTitle').text('Add user'); $('#uPw').prop('required', true); $('#uPwHint').text(''); $('#uActive').prop('checked', true); modal.show();
});
$('.editUser').on('click', function(){
  const u = $(this).data('user');
  $('#userForm').attr('action', "{{ url('users') }}/" + u.id); $('#uMethod').prop('disabled', false);
  $('#uTitle').text('Edit user'); $('#uName').val(u.name); $('#uEmail').val(u.email); $('#uRole').val(u.role); $('#uDept').val(u.department_id || '');
  $('#uPw').val('').prop('required', false); $('#uPwHint').text('(leave empty to keep)'); $('#uActive').prop('checked', !!u.is_active); modal.show();
});
</script>
@endpush
