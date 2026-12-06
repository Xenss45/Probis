<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\ContactLeadRequest;
use App\Models\Lead;
use App\Models\LeadStatusLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class LeadController extends Controller
{
    private const STATUSES = [
        Lead::STATUS_BARU,
        Lead::STATUS_VALID,
        Lead::STATUS_TIDAK_VALID,
        Lead::STATUS_DUPLIKAT,
        Lead::STATUS_DIARSIPKAN,
        Lead::STATUS_SUDAH_DIHUBUNGI,
    ];

    public function index(Request $request): View
    {
        $filters = $request->validate([
            'status' => ['nullable', 'string', 'in:'.implode(',', self::STATUSES)],
            'q' => ['nullable', 'string', 'max:120'],
        ], [
            'status.in' => 'Status filter tidak dikenal.',
            'q.max' => 'Pencarian maksimal 120 karakter.',
        ]);

        $query = Lead::query()->with('contactedBy');

        if (! empty($filters['status'])) {
            $query->where('status', $filters['status']);
        }

        if (! empty($filters['q'])) {
            $term = trim($filters['q']);
            $phoneTerm = preg_replace('/[\s+-]+/', '', $term);
            $query->where(function ($builder) use ($term, $phoneTerm): void {
                $builder->where('name', 'like', '%'.$term.'%')
                    ->orWhere('phone', 'like', '%'.$term.'%')
                    ->orWhere('phone_normalized', 'like', '%'.$phoneTerm.'%');
            });
        }

        return view('admin.leads.index', [
            'leads' => $query->latest('created_at')->latest('id')->paginate(15)->withQueryString(),
            'statuses' => self::STATUSES,
            'filters' => $filters,
        ]);
    }

    public function show(Lead $lead): View
    {
        return view('admin.leads.show', [
            'lead' => $lead->load(['contactedBy', 'statusLogs.user']),
        ]);
    }

    public function markValid(Lead $lead): RedirectResponse
    {
        $this->transition($lead, Lead::STATUS_VALID, [
            'validated_at' => now(),
        ], [Lead::STATUS_BARU]);

        return back()->with('success', 'Lead ditandai valid.');
    }

    public function markInvalid(Lead $lead): RedirectResponse
    {
        $this->transition($lead, Lead::STATUS_TIDAK_VALID, [
            'validated_at' => now(),
        ], [Lead::STATUS_BARU]);

        return back()->with('success', 'Lead ditandai tidak valid.');
    }

    public function contact(ContactLeadRequest $request, Lead $lead): RedirectResponse
    {
        $contactedAt = now();

        $this->transition($lead, Lead::STATUS_SUDAH_DIHUBUNGI, [
            'contacted_at' => $contactedAt,
            'contacted_by' => Auth::id(),
            'note' => $request->validated('note'),
        ], [Lead::STATUS_VALID]);

        return back()->with('success', 'Waktu kontak dan catatan berhasil disimpan.');
    }

    public function archive(Lead $lead): RedirectResponse
    {
        $this->transition($lead, Lead::STATUS_DIARSIPKAN, [], [
            Lead::STATUS_DUPLIKAT,
            Lead::STATUS_TIDAK_VALID,
        ]);

        return back()->with('success', 'Lead berhasil diarsipkan.');
    }

    private function transition(Lead $lead, string $toStatus, array $attributes, array $allowedFrom): void
    {
        DB::transaction(function () use ($lead, $toStatus, $attributes, $allowedFrom): void {
            $lockedLead = Lead::query()->lockForUpdate()->findOrFail($lead->id);
            $fromStatus = $lockedLead->status;

            abort_unless(in_array($fromStatus, $allowedFrom, true), 409, 'Status lead sudah berubah atau aksi tidak tersedia.');

            if ($toStatus === Lead::STATUS_SUDAH_DIHUBUNGI) {
                $attributes['response_minutes'] = intdiv(
                    (int) $lockedLead->created_at->diffInSeconds($attributes['contacted_at']),
                    60
                );
            }

            $lockedLead->fill($attributes);
            $lockedLead->status = $toStatus;
            $lockedLead->save();

            LeadStatusLog::create([
                'lead_id' => $lockedLead->id,
                'user_id' => Auth::id(),
                'from_status' => $fromStatus,
                'to_status' => $toStatus,
                'created_at' => now(),
            ]);
        });
    }
}
