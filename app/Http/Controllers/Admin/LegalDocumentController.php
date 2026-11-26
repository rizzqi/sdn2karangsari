<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\LegalDocument;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class LegalDocumentController extends Controller
{
    public function index(Request $request)
    {
        $query = LegalDocument::query();

        if ($search = $request->input('search')) {
            $query->where('title', 'like', "%{$search}%");
        }

        if ($type = $request->input('type')) {
            $query->where('type', $type);
        }

        $legalDocuments = $query->sorted()->paginate(12)->withQueryString();

        return view('admin.legal-documents.index', compact('legalDocuments'));
    }

    public function create()
    {
        return view('admin.legal-documents.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'type' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'content' => 'nullable|string',
            'file_pdf' => 'nullable|file|mimes:pdf|max:20480',
            'issued_date' => 'nullable|date',
            'issued_by' => 'nullable|string|max:255',
            'is_published' => 'nullable|boolean',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $validated['slug'] = Str::slug($validated['title']);
        $validated['is_published'] = $request->boolean('is_published');

        if ($request->hasFile('file_pdf')) {
            $path = $request->file('file_pdf')->store('legal-documents', 'public');
            $validated['file_url'] = $path;
        }
        unset($validated['file_pdf']);

        LegalDocument::create($validated);

        return redirect()->route('admin.legal-documents.index')
            ->with('success', 'Dokumen hukum berhasil ditambahkan.');
    }

    public function edit(LegalDocument $legalDocument)
    {
        return view('admin.legal-documents.edit', compact('legalDocument'));
    }

    public function update(Request $request, LegalDocument $legalDocument)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'type' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'content' => 'nullable|string',
            'file_pdf' => 'nullable|file|mimes:pdf|max:20480',
            'issued_date' => 'nullable|date',
            'issued_by' => 'nullable|string|max:255',
            'is_published' => 'nullable|boolean',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $validated['slug'] = Str::slug($validated['title']);
        $validated['is_published'] = $request->boolean('is_published');

        if ($request->hasFile('file_pdf')) {
            if ($legalDocument->file_url && Storage::disk('public')->exists($legalDocument->file_url)) {
                Storage::disk('public')->delete($legalDocument->file_url);
            }
            $path = $request->file('file_pdf')->store('legal-documents', 'public');
            $validated['file_url'] = $path;
        } elseif ($request->boolean('remove_pdf')) {
            if ($legalDocument->file_url && Storage::disk('public')->exists($legalDocument->file_url)) {
                Storage::disk('public')->delete($legalDocument->file_url);
            }
            $validated['file_url'] = null;
        }
        unset($validated['file_pdf']);

        $legalDocument->update($validated);

        return redirect()->route('admin.legal-documents.index')
            ->with('success', 'Dokumen hukum berhasil diperbarui.');
    }

    public function destroyPdf(LegalDocument $legalDocument)
    {
        if ($legalDocument->file_url && Storage::disk('public')->exists($legalDocument->file_url)) {
            Storage::disk('public')->delete($legalDocument->file_url);
        }

        $legalDocument->update([
            'file_url' => null,
        ]);

        return redirect()->back()
            ->with('success', 'Berkas PDF berhasil dihapus dari dokumen ini.');
    }

    public function destroy(LegalDocument $legalDocument)
    {
        if ($legalDocument->file_url && Storage::disk('public')->exists($legalDocument->file_url)) {
            Storage::disk('public')->delete($legalDocument->file_url);
        }

        $legalDocument->delete();

        return redirect()->route('admin.legal-documents.index')
            ->with('success', 'Dokumen hukum berhasil dihapus.');
    }
}
