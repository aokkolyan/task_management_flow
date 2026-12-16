@extends('layouts.app')
@section('title', 'Notifications')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <h4 class="mb-0">Notifications <small class="text-muted fs-6">ការជូនដំណឹង</small></h4>
  <form method="POST" action="{{ route('notifications.readAll') }}">@csrf<button class="btn btn-sm btn-outline-secondary">Mark all as read</button></form>
</div>
<div class="card"><div class="list-group list-group-flush">
@forelse($items as $n)
  <a href="{{ route('notifications.open', $n->id) }}" class="list-group-item list-group-item-action {{ $n->read_at ? '' : 'fw-medium bg-light' }}">
    {{ $n->data['message'] ?? '' }}<br><small class="text-muted">{{ $n->data['title'] ?? '' }} · {{ $n->created_at->diffForHumans() }}</small></a>
@empty
  <div class="list-group-item text-muted">No notifications yet.</div>
@endforelse
</div></div>
<div class="mt-3">{{ $items->links() }}</div>
@endsection
