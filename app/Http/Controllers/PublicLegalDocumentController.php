<?php

namespace App\Http\Controllers;

use App\Models\LegalDocument;
use Illuminate\Http\Request;

class PublicLegalDocumentController extends Controller
{
    public function index(Request $request)
    {
        $query = LegalDocument::published()->sorted();

        if ($request->filled('search')) {
            $search = trim($request->search);
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('issued_by', 'like', "%{$search}%")
                  ->orWhere('content', 'like', "%{$search}%");
            });
        }

        if ($request->filled('type') && $request->type !== 'all') {
            $query->where('type', $request->type);
        }

        $legalDocuments = $query->get();

        // Calculate counts for filter tabs & statistics
        $allPublished = LegalDocument::published()->get();
        $totalCount = $allPublished->count();
        $pdfCount = $allPublished->whereNotNull('file_url')->filter(fn ($d) => !empty($d->file_url))->count();
        $typeCounts = [
            'all' => $totalCount,
            'sk' => $allPublished->where('type', 'sk')->count(),
            'izin' => $allPublished->where('type', 'izin')->count(),
            'peraturan' => $allPublished->where('type', 'peraturan')->count(),
            'akta' => $allPublished->where('type', 'akta')->count(),
            'lainnya' => $allPublished->where('type', 'lainnya')->count(),
        ];

        return view('legal-documents.index', compact('legalDocuments', 'typeCounts', 'totalCount', 'pdfCount'));
    }

    public function show(LegalDocument $legalDocument)
    {
        abort_unless($legalDocument->is_published, 404);

        $otherDocuments = LegalDocument::published()
            ->where('id', '!=', $legalDocument->id)
            ->sorted()
            ->take(4)
            ->get();

        return view('legal-documents.show', [
            'document' => $legalDocument,
            'otherDocuments' => $otherDocuments,
        ]);
    }
}
