<?php

namespace App\Http\Controllers;

use App\Models\Lead;
use Illuminate\Support\Collection;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReportController extends Controller
{
    public function index(): View
    {
        return view('reports.index', $this->reportData());
    }

    public function export(): StreamedResponse
    {
        $data = $this->reportData();

        return response()->streamDownload(function () use ($data): void {
            $output = fopen('php://output', 'w');
            fwrite($output, "\xEF\xBB\xBF");

            fputcsv($output, ['SIM Leads PMB - Rekap target usulan']);
            fputcsv($output, ['KPI', 'Nilai']);
            fputcsv($output, ['Rata-rata waktu kontak pertama (menit)', $data['averageMinutes'] ?? 'Belum ada data']);
            fputcsv($output, ['Median waktu kontak pertama (menit)', $data['medianMinutes'] ?? 'Belum ada data']);
            fputcsv($output, ['Dihubungi kurang dari 15 menit (%)', $data['underFifteenPercent']]);
            fputcsv($output, ['Lead tersimpan di database', $data['recordedCount']]);
            fputcsv($output, ['Jumlah isian form', $data['submissionCount']]);
            fputcsv($output, ['Lead layak yang sudah dihubungi (%)', $data['eligibleContactPercent']]);
            fputcsv($output, []);
            fputcsv($output, ['Jumlah leads per hari', 'Tanggal', 'Jumlah']);

            foreach ($data['dailyLeads'] as $day) {
                fputcsv($output, ['Jumlah leads per hari', $day['label'], $day['count']]);
            }

            fputcsv($output, []);
            fputcsv($output, ['Jumlah leads per sumber iklan', 'Sumber', 'Jumlah']);

            foreach ($data['sourceLeads'] as $source) {
                fputcsv($output, ['Jumlah leads per sumber iklan', $source['label'], $source['count']]);
            }

            fclose($output);
        }, 'rekap-sim-leads-pmb.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    private function reportData(): array
    {
        $responses = Lead::query()
            ->whereNotNull('contacted_at')
            ->whereNotNull('response_minutes')
            ->pluck('response_minutes')
            ->map(static fn ($minutes): int => (int) $minutes)
            ->sort()
            ->values();

        $contactedCount = $responses->count();
        $average = $contactedCount > 0 ? round($responses->avg(), 1) : null;
        $median = $this->median($responses);
        $underFifteen = $responses->filter(static fn (int $minutes): bool => $minutes < 15)->count();

        $eligibleStatuses = [
            Lead::STATUS_BARU,
            Lead::STATUS_VALID,
            Lead::STATUS_SUDAH_DIHUBUNGI,
        ];
        $eligibleCount = Lead::query()->whereIn('status', $eligibleStatuses)->count();
        $eligibleContactCount = Lead::query()
            ->whereIn('status', $eligibleStatuses)
            ->whereNotNull('contacted_at')
            ->count();

        $recordedCount = Lead::count();
        $daily = Lead::query()
            ->where('created_at', '>=', now()->subDays(6)->startOfDay())
            ->get(['created_at'])
            ->groupBy(static fn (Lead $lead): string => $lead->created_at->format('Y-m-d'));

        $dailyLeads = collect(range(6, 0))
            ->map(function (int $daysAgo) use ($daily): array {
                $date = now()->subDays($daysAgo)->startOfDay();
                $key = $date->format('Y-m-d');

                return [
                    'label' => $date->format('d/m'),
                    'count' => $daily->get($key, collect())->count(),
                ];
            });

        $sourceLeads = Lead::query()
            ->selectRaw('source, COUNT(*) AS total')
            ->groupBy('source')
            ->orderByDesc('total')
            ->get()
            ->map(static fn (Lead $lead): array => [
                'label' => $lead->source,
                'count' => (int) $lead->total,
            ]);

        return [
            'averageMinutes' => $average,
            'medianMinutes' => $median,
            'underFifteenPercent' => $contactedCount > 0 ? round($underFifteen / $contactedCount * 100, 1) : 0,
            'contactedCount' => $contactedCount,
            'eligibleCount' => $eligibleCount,
            'eligibleContactCount' => $eligibleContactCount,
            'eligibleContactPercent' => $eligibleCount > 0 ? round($eligibleContactCount / $eligibleCount * 100, 1) : 0,
            'recordedCount' => $recordedCount,
            'submissionCount' => $recordedCount,
            'recordingPercent' => $recordedCount > 0 ? 100 : 0,
            'dailyLeads' => $dailyLeads,
            'sourceLeads' => $sourceLeads,
            'dailyMax' => max(1, (int) $dailyLeads->max('count')),
            'sourceMax' => max(1, (int) $sourceLeads->max('count')),
        ];
    }

    private function median(Collection $values): ?float
    {
        $count = $values->count();

        if ($count === 0) {
            return null;
        }

        $middle = intdiv($count, 2);

        return $count % 2 === 1
            ? (float) $values->get($middle)
            : ($values->get($middle - 1) + $values->get($middle)) / 2;
    }
}
