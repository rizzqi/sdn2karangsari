<?php

namespace App\Http\Controllers\Admin\Ppdb;

use App\Http\Controllers\Controller;
use App\Models\PpdbDocument;
use Illuminate\Http\Request;

class DocumentController extends Controller
{
    public function verify(Request $request, PpdbDocument $document)
    {
        $validated = $request->validate([
            'verification_status' => 'required|string|in:approved,rejected',
            'reject_reason' => 'required_if:verification_status,rejected|nullable|string',
        ]);

        $document->update([
            'verification_status' => $validated['verification_status'],
            'reject_reason' => $validated['reject_reason'] ?? null,
        ]);

        return redirect()->route('admin.ppdb.registrations.show', $document->registration)
            ->with('success', 'Dokumen berhasil diverifikasi.');
    }
}
