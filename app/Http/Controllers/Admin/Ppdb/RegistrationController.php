<?php

namespace App\Http\Controllers\Admin\Ppdb;

use App\Http\Controllers\Controller;
use App\Models\PpdbRegistration;
use App\Models\PpdbStatusLog;
use App\Models\PpdbWave;
use Illuminate\Http\Request;

class RegistrationController extends Controller
{
    public function index(Request $request)
    {
        $query = PpdbRegistration::with('wave');

        if ($waveId = $request->input('wave_id')) {
            $query->byWave($waveId);
        }

        if ($status = $request->input('status')) {
            $query->byStatus($status);
        }

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('full_name', 'like', "%{$search}%")
                  ->orWhere('registration_number', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $registrations = $query->latest('submitted_at')->paginate(15)->withQueryString();
        $waves = PpdbWave::orderByDesc('is_active')->orderByDesc('created_at')->get();

        return view('admin.ppdb.registrations.index', compact('registrations', 'waves'));
    }

    public function show(PpdbRegistration $registration)
    {
        $registration->load([
            'wave',
            'documents.documentType',
            'schedules',
            'statusLogs.changedBy',
        ]);

        $statuses = [
            'draft', 'submitted',
            'document_review', 'document_revision', 'scheduled_test',
            'passed_test', 'failed_test', 'accepted', 'rejected',
        ];

        return view('admin.ppdb.registrations.show', compact('registration', 'statuses'));
    }

    public function updateStatus(Request $request, PpdbRegistration $registration)
    {
        $validated = $request->validate([
            'status' => 'required|string|in:draft,submitted,document_review,document_revision,scheduled_test,passed_test,failed_test,accepted,rejected',
            'admin_note' => 'nullable|string',
        ]);

        $fromStatus = $registration->status;

        $registration->update([
            'status' => $validated['status'],
            'admin_note' => $validated['admin_note'] ?? $registration->admin_note,
        ]);

        PpdbStatusLog::create([
            'registration_id' => $registration->id,
            'changed_by_user_id' => auth()->id(),
            'from_status' => $fromStatus,
            'to_status' => $validated['status'],
            'note' => $validated['admin_note'] ?? null,
        ]);

        return redirect()->route('admin.ppdb.registrations.show', $registration)
            ->with('success', 'Status pendaftaran berhasil diperbarui.');
    }
}
