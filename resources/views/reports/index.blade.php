@extends('layouts.app')
@section('title', 'Reports')
@section('content')
<h4 class="mb-3">Reports <small class="text-muted fs-6">សមត្ថភាព និងរបាយការណ៍បុគ្គលិក</small></h4>
<form method="GET" class="row g-2 mb-3 align-items-end">
  <div class="col-6 col-md-2"><label class="form-label small">Period</label>
    <select name="period" class="form-select">@foreach(['daily','weekly','monthly'] as $p)<option value="{{ $p }}" @selected($period == $p)>{{ ucfirst($p) }}</option>@endforeach</select></div>
  <div class="col-6 col-md-2"><label class="form-label small">Date</label><input type="date" name="date" class="form-control" value="{{ request('date', today()->toDateString()) }}"></div>
  <div class="col-auto"><button class="btn btn-primary">Show</button></div>
  <div class="col-auto ms-md-auto d-flex gap-2">
    <a class="btn btn-outline-success" href="{{ route('reports.csv', request()->query()) }}">Export Excel (CSV)</a>
    <a class="btn btn-outline-danger" href="{{ route('reports.pdf', request()->query()) }}">Export PDF</a>
  </div>
</form>
<p class="text-muted small">Tasks with a deadline from {{ $from->format('Y-m-d') }} to {{ $to->format('Y-m-d') }}.</p>

<div class="card mb-3"><div class="card-body"><h6>Completed vs open tasks</h6><canvas id="rc" height="110"></canvas></div></div>
<div class="card"><div class="table-responsive"><table class="table align-middle mb-0">
  <thead><tr><th>Employee</th><th>Department</th><th>Assigned</th><th>Completed</th><th>Overdue</th><th>Open workload</th><th style="width:20%">Completion rate</th></tr></thead>
  <tbody>@forelse($rows as $x)
    <tr><td>{{ $x['name'] }}</td><td>{{ $x['dept'] }}</td><td>{{ $x['assigned'] }}</td><td>{{ $x['completed'] }}</td><td>{{ $x['overdue'] }}</td><td>{{ $x['open'] }}</td>
      <td><div class="progress" style="height:7px"><div class="progress-bar bg-success" style="width:{{ $x['rate'] }}%"></div></div><small>{{ $x['rate'] }}%</small></td></tr>
  @empty <tr><td colspan="7" class="text-center text-muted py-3">No data.</td></tr> @endforelse</tbody></table></div></div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
const rows = @json($rows);
new Chart($('#rc'), {type:'bar', data:{labels:rows.map(r=>r.name), datasets:[
  {label:'Completed', data:rows.map(r=>r.completed), backgroundColor:'#2f8f4e'},
  {label:'Open', data:rows.map(r=>r.open), backgroundColor:'#0d9aa6'},
  {label:'Overdue', data:rows.map(r=>r.overdue), backgroundColor:'#c23b3b'}]},
  options:{scales:{y:{beginAtZero:true,ticks:{precision:0}}}}});
</script>
@endpush
