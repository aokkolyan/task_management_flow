<!doctype html>
<html lang="km">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">
<title>@yield('title', 'TaskFlow')</title>
<link href="https://fonts.googleapis.com/css2?family=Kantumruy+Pro:wght@400;500;700&display=swap" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
<style>
body{font-family:'Kantumruy Pro',system-ui,sans-serif;background:#eef2f4}
.side{width:230px;min-height:100vh;background:#0f2a33}
.side a{color:#cfe0e5;text-decoration:none;display:block;padding:.55rem .9rem;border-radius:8px;margin-bottom:2px}
.side a small{display:block;opacity:.65;font-size:.7rem}
.side a.active,.side a:hover{background:rgba(255,255,255,.1);color:#fff}
.card{border-color:#d6dfe3}
</style>
@stack('styles')
</head>
<body>
@php
$u = auth()->user();
$unread = $u->unreadNotifications()->count();
$menu = [
 ['dashboard', 'Dashboard', 'ផ្ទាំងគ្រប់គ្រងការងារ', true],
 ['tasks.index', 'Tasks', 'ការបង្កើត និងចាត់ចែងការងារ', true],
 ['board', 'Progress', 'ការតាមដានវឌ្ឍនភាព', true],
 ['deadlines.index', 'Deadlines', 'កាលកំណត់ និងការជូនដំណឹង', true],
 ['reports.index', 'Reports', 'សមត្ថភាព និងរបាយការណ៍', $u->isManager()],
 ['users.index', 'Users & Security', 'សិទ្ធិ និងសុវត្ថិភាព', $u->isAdmin()],
 ['audit', 'Audit log', 'កំណត់ត្រាសកម្មភាព', $u->isAdmin()],
];
@endphp
<div class="d-flex">
<aside class="side p-3 d-none d-md-block flex-shrink-0">
  <h5 class="text-white mb-4 px-2">TaskFlow</h5>
  @foreach($menu as [$route, $en, $km, $show])
    @if($show)
      <a href="{{ route($route) }}" class="{{ request()->routeIs(Str::before($route, '.') . '*') ? 'active' : '' }}">{{ $en }}<small>{{ $km }}</small></a>
    @endif
  @endforeach
</aside>
<main class="flex-grow-1 p-3 p-md-4" style="min-width:0">
  <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
    <div class="dropdown d-md-none">
      <button class="btn btn-sm btn-dark dropdown-toggle" data-bs-toggle="dropdown">Menu</button>
      <ul class="dropdown-menu">
        @foreach($menu as [$route, $en, $km, $show])
          @if($show)<li><a class="dropdown-item" href="{{ route($route) }}">{{ $en }}</a></li>@endif
        @endforeach
      </ul>
    </div>
    <div class="ms-auto d-flex gap-3 align-items-center flex-wrap">
      <a href="{{ route('notifications.index') }}" class="btn btn-sm btn-outline-secondary">Notifications @if($unread)<span class="badge text-bg-danger">{{ $unread }}</span>@endif</a>
      <span class="small text-muted">{{ $u->name }} · {{ ucfirst($u->role) }}</span>
      <form method="POST" action="{{ route('logout') }}">@csrf<button class="btn btn-sm btn-outline-dark">Log out</button></form>
    </div>
  </div>

  @if(session('ok'))<div class="alert alert-success py-2">{{ session('ok') }}</div>@endif
  @if($errors->any())<div class="alert alert-danger py-2"><ul class="mb-0">@foreach($errors->all() as $e)<li>{{ $e }}</li>@endforeach</ul></div>@endif

  @yield('content')
</main>
</div>
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script>$.ajaxSetup({headers:{'X-CSRF-TOKEN':$('meta[name=csrf-token]').attr('content')}});</script>
@stack('scripts')
</body>
</html>
