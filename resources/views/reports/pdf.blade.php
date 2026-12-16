<html><head><meta charset="utf-8"><style>
body{font-family:sans-serif;font-size:11pt} table{border-collapse:collapse;width:100%} th,td{border:1px solid #999;padding:5px;text-align:left} th{background:#eee}
</style></head><body>
<h2>Employee performance report</h2>
<p>Period: {{ $from->format('Y-m-d') }} to {{ $to->format('Y-m-d') }}</p>
<table><tr><th>Employee</th><th>Department</th><th>Assigned</th><th>Completed</th><th>Overdue</th><th>Open</th><th>Rate</th></tr>
@foreach($rows as $x)<tr><td>{{ $x['name'] }}</td><td>{{ $x['dept'] }}</td><td>{{ $x['assigned'] }}</td><td>{{ $x['completed'] }}</td><td>{{ $x['overdue'] }}</td><td>{{ $x['open'] }}</td><td>{{ $x['rate'] }}%</td></tr>@endforeach
</table></body></html>
