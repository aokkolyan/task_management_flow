<?php

namespace App\Http\Controllers;

use App\Models\AuditLog;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    public function index(Request $r)
    {
        [$from, $to, $rows, $period] = $this->data($r);

        return view('reports.index', compact('from', 'to', 'rows', 'period'));
    }

    public function csv(Request $r)
    {
        [$from, $to, $rows] = $this->data($r);
        AuditLog::record('Exported CSV report');

        return response()->streamDownload(function () use ($rows) {
            $o = fopen('php://output', 'w');
            fwrite($o, "\xEF\xBB\xBF"); // UTF-8 BOM so Excel shows Khmer correctly
            fputcsv($o, ['Employee', 'Department', 'Assigned', 'Completed', 'Overdue', 'Open', 'Completion rate %'], ',', '"', '\\');
            foreach ($rows as $x) {
                fputcsv($o, [$x['name'], $x['dept'], $x['assigned'], $x['completed'], $x['overdue'], $x['open'], $x['rate']], ',', '"', '\\');
            }
            fclose($o);
        }, 'report-' . $from->toDateString() . '.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    public function pdf(Request $r)
    {
        abort_unless(class_exists(\Mpdf\Mpdf::class), 500, 'Run: composer require mpdf/mpdf');
        [$from, $to, $rows] = $this->data($r);
        AuditLog::record('Exported PDF report');

        $mpdf = new \Mpdf\Mpdf(['tempDir' => storage_path('app/mpdf')]);
        $mpdf->WriteHTML(view('reports.pdf', compact('from', 'to', 'rows'))->render());

        return response($mpdf->Output('', 'S'), 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="report-' . $from->toDateString() . '.pdf"',
        ]);
    }

    private function data(Request $r): array
    {
        $r->validate(['period' => 'nullable|in:daily,weekly,monthly', 'date' => 'nullable|date']);
        $d = Carbon::parse($r->query('date', today()->toDateString()));
        $period = $r->query('period', 'weekly');

        [$from, $to] = match ($period) {
            'daily' => [$d->copy()->startOfDay(), $d->copy()->endOfDay()],
            'monthly' => [$d->copy()->startOfMonth(), $d->copy()->endOfMonth()],
            default => [$d->copy()->startOfWeek(), $d->copy()->endOfWeek()],
        };

        $in = fn ($q) => $q->whereBetween('due_date', [$from->toDateString(), $to->toDateString()]);

        $rows = User::with('department')->whereIn('role', ['employee', 'manager'])->where('is_active', true)
            ->withCount([
                'tasks as assigned' => $in,
                'tasks as completed' => fn ($q) => $in($q)->where('status', 'completed'),
                'tasks as overdue' => fn ($q) => $in($q)->overdue(),
                'tasks as open_count' => fn ($q) => $in($q)->where('status', '!=', 'completed'),
            ])->orderBy('name')->get()
            ->map(fn ($u) => [
                'name' => $u->name,
                'dept' => $u->department->name ?? '-',
                'assigned' => (int) $u->assigned,
                'completed' => (int) $u->completed,
                'overdue' => (int) $u->overdue,
                'open' => (int) $u->open_count,
                'rate' => $u->assigned ? (int) round($u->completed / $u->assigned * 100) : 0,
            ])->all();

        return [$from, $to, $rows, $period];
    }
}
