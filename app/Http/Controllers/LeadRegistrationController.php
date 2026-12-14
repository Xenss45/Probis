<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreLeadRequest;
use App\Models\Lead;
use App\Models\LeadStatusLog;
use App\Models\User;
use App\Notifications\NewLeadNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Illuminate\View\View;

class LeadRegistrationController extends Controller
{
    public function create(): View
    {
        $sources = StoreLeadRequest::SOURCES;
        $requestedSource = trim((string) request()->query('src', ''));
        $source = collect($sources)->first(
            fn (string $option): bool => mb_strtolower($option) === mb_strtolower($requestedSource)
        );

        return view('leads.create', [
            'sources' => $sources,
            'selectedSource' => $source ?? ($requestedSource !== '' ? 'Lainnya' : ''),
            'submissionResult' => session('lead_submission'),
        ]);
    }

    public function store(StoreLeadRequest $request): RedirectResponse
    {
        $data = $request->validated();
        $duplicate = Lead::query()
            ->where('phone_normalized', $data['phone'])
            ->orWhereRaw('LOWER(email) = ?', [$data['email']])
            ->exists();

        $lead = DB::transaction(function () use ($data, $duplicate): Lead {
            $lead = Lead::create([
                'name' => $data['name'],
                'phone' => $data['phone'],
                'phone_normalized' => $data['phone'],
                'email' => $data['email'],
                'prodi' => $data['prodi'],
                'source' => $data['source'],
                'status' => $duplicate ? Lead::STATUS_DUPLIKAT : Lead::STATUS_BARU,
            ]);

            LeadStatusLog::create([
                'lead_id' => $lead->id,
                'user_id' => null,
                'from_status' => null,
                'to_status' => $lead->status,
                'created_at' => $lead->created_at,
            ]);

            return $lead;
        });

        Notification::send(
            User::query()->where('role', 'admin')->get(),
            new NewLeadNotification($lead)
        );

        return to_route('leads.create')->with('lead_submission', [
            'duplicate' => $duplicate,
        ]);
    }
}
