@extends('layouts.app')
@section('title', 'Audit log')
@section('content')
<h4 class="mb-3">Audit log <small class="text-muted fs-6">កំណត់ត្រាសកម្មភាព</small></h4>
<div class="card"><div class="table-responsive"><table class="table table-sm align-middle mb-0">
  <thead><tr><th>Time</th><th>User</th><th>Action</th><th>IP</th></tr></thead>
  <tbody>@foreach($logs as $l)<tr><td class="text-nowrap">{{ $l->created_at->format('Y-m-d H:i:s') }}</td><td>{{ $l->user->name ?? 'System' }}</td><td>{{ $l->action }}</td><td>{{ $l->ip }}</td></tr>@endforeach</tbody></table></div></div>
<div class="mt-3">{{ $logs->links() }}</div>
@endsection
