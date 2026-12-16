@extends('layouts.app')
@section('title', 'Deadlines')
@push('styles')<style>.fc a{text-decoration:none}</style>@endpush
@section('content')
<h4 class="mb-3">Deadlines <small class="text-muted fs-6">កាលកំណត់ និងការជូនដំណឹង</small></h4>
<div class="row g-3">
  <div class="col-lg-7"><div class="card"><div class="card-body"><div id="calendar"></div></div></div></div>
  <div class="col-lg-5">
    <div class="card mb-3"><div class="card-body">
      <form method="GET" class="d-flex justify-content-between align-items-center mb-2"><h6 class="mb-0">Schedule for {{ $day->format('Y-m-d') }}</h6>
        <input type="date" name="date" value="{{ $day->format('Y-m-d') }}" class="form-control form-control-sm w-auto" onchange="this.form.submit()"></form>
      @forelse($daily as $t)<div class="border-bottom py-1"><a href="{{ route('tasks.show', $t) }}">{{ $t->title }}</a> <small class="text-muted">· {{ $t->assignee->name ?? 'Dept' }} · {{ App\Models\Task::STATUSES[$t->status] }}</small></div>
      @empty <p class="small text-muted mb-0">No deadlines on this day.</p> @endforelse
    </div></div>

    <div class="card"><div class="card-body"><h6>Reminders</h6>
      @foreach($overdue as $t)<div class="border-start border-4 border-danger bg-light ps-2 py-1 mb-2"><b>Overdue</b> · <a href="{{ route('tasks.show', $t) }}">{{ $t->title }}</a><br><small class="text-muted">{{ $t->assignee->name ?? 'Dept' }} · due {{ $t->due_date->format('Y-m-d') }}</small></div>@endforeach
      @foreach($soon as $t)<div class="border-start border-4 border-warning bg-light ps-2 py-1 mb-2"><b>Due soon</b> · <a href="{{ route('tasks.show', $t) }}">{{ $t->title }}</a><br><small class="text-muted">{{ $t->assignee->name ?? 'Dept' }} · due {{ $t->due_date->format('Y-m-d') }}</small></div>@endforeach
      @foreach($review as $t)<div class="border-start border-4 border-primary bg-light ps-2 py-1 mb-2"><b>Needs approval</b> · <a href="{{ route('tasks.show', $t) }}">{{ $t->title }}</a><br><small class="text-muted">{{ $t->assignee->name ?? 'Dept' }}</small></div>@endforeach
      @if($overdue->isEmpty() && $soon->isEmpty() && $review->isEmpty())<p class="small text-muted mb-0">All clear. No reminders right now.</p>@endif
      <p class="small text-muted mt-3 mb-0">Email reminders are sent daily by the <code>tasks:remind</code> command.</p>
    </div></div>
  </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/fullcalendar@6.1.15/index.global.min.js"></script>
<script>
const cal = new FullCalendar.Calendar(document.getElementById('calendar'), {
  initialView: 'dayGridMonth', height: 'auto', firstDay: 1,
  headerToolbar: {left: 'prev,next today', center: 'title', right: 'dayGridMonth,listWeek'},
  events: "{{ route('deadlines.events') }}",
  dateClick: i => { location = '?date=' + i.dateStr; }
});
cal.render();
</script>
@endpush
