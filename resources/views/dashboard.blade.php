@extends('layouts.app')
@section('title', 'Dashboard')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <h4 class="mb-0">Dashboard <small class="text-muted fs-6">ផ្ទាំងគ្រប់គ្រងការងារ</small></h4>
  <small class="text-muted"><span class="text-success">●</span> Live · <span id="upd">{{ $s['updated'] }}</span></small>
</div>

<div class="row g-3 mb-3">
@foreach([['total','Total tasks','#14262e'],['todo','Pending','#5d7079'],['in_progress','In progress','#0d6e78'],['completed','Completed','#2f8f4e'],['overdue','Overdue','#c23b3b']] as [$k, $l, $c])
  <div class="col-6 col-lg"><div class="card h-100" style="border-left:4px solid {{ $c }}"><div class="card-body py-3">
    <div class="fs-2 fw-bold" id="s-{{ $k }}">{{ $s[$k] }}</div><div class="text-muted small">{{ $l }}</div>
  </div></div></div>
@endforeach
</div>

<div class="row g-3">
  <div class="col-lg-5"><div class="card h-100"><div class="card-body"><h6>Tasks by status</h6><canvas id="cStatus" height="200"></canvas></div></div></div>
  @if(auth()->user()->isManager())
  <div class="col-lg-7"><div class="card h-100"><div class="card-body"><h6>Team workload</h6><canvas id="cTeam" height="200"></canvas></div></div></div>
  <div class="col-12"><div class="card"><div class="card-body"><h6>Team productivity</h6>
    <div class="table-responsive"><table class="table table-sm align-middle mb-0">
      <thead><tr><th>Name</th><th>Assigned</th><th>Completed</th><th>Overdue</th><th style="width:30%">Completion</th></tr></thead>
      <tbody id="teamBody"></tbody></table></div>
  </div></div></div>
  @endif
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
const isMgr = @json(auth()->user()->isManager());
const statusChart = new Chart($('#cStatus'), {type:'doughnut',
  data:{labels:['To do','In progress','Pending review','Completed'],datasets:[{data:[0,0,0,0],backgroundColor:['#8fa5ae','#0d9aa6','#7a5bc4','#2f8f4e']}]}});
const teamChart = isMgr ? new Chart($('#cTeam'), {type:'bar',
  data:{labels:[],datasets:[{label:'Completed',data:[],backgroundColor:'#2f8f4e'},{label:'Open',data:[],backgroundColor:'#0d9aa6'}]},
  options:{scales:{x:{stacked:true},y:{stacked:true,beginAtZero:true,ticks:{precision:0}}}}}) : null;

function render(s){
  ['total','todo','in_progress','completed','overdue'].forEach(k => $('#s-'+k).text(s[k]));
  statusChart.data.datasets[0].data = [s.todo, s.in_progress, s.pending_review, s.completed]; statusChart.update();
  $('#upd').text(s.updated);
  if(!isMgr) return;
  teamChart.data.labels = s.team.map(t => t.name);
  teamChart.data.datasets[0].data = s.team.map(t => t.completed);
  teamChart.data.datasets[1].data = s.team.map(t => t.assigned - t.completed);
  teamChart.update();
  $('#teamBody').html(s.team.map(t => `<tr><td>${$('<i>').text(t.name).html()}</td><td>${t.assigned}</td><td>${t.completed}</td><td>${t.overdue}</td>
    <td><div class="progress" style="height:8px"><div class="progress-bar" style="width:${t.rate}%"></div></div><small>${t.rate}%</small></td></tr>`).join(''));
}
render(@json($s));
setInterval(() => $.getJSON("{{ route('dashboard.stats') }}", render), 30000);
</script>
@endpush
