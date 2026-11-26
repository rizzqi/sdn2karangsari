<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SchoolFinance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class SchoolFinanceController extends Controller
{
    public function index(Request $request)
    {
        $query = SchoolFinance::query();

        if ($search = $request->input('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($year = $request->input('year')) {
            $query->byYear($year);
        }

        if ($category = $request->input('category')) {
            $query->byCategory($category);
        }

        $finances = $query->sorted()->paginate(12)->withQueryString();

        $years = SchoolFinance::select('fiscal_year')
            ->distinct()
            ->orderByDesc('fiscal_year')
            ->pluck('fiscal_year');

        $categories = [
            'BOS Reguler',
            'BOS Kinerja',
            'RKAS / RAPBS',
            'Bantuan Komite & CSR',
            'BOSDA / Pemda',
        ];

        // Overall stats
        $totalReports = SchoolFinance::count();
        $totalBudgetSum = SchoolFinance::sum('total_budget');
        $totalSpentSum = SchoolFinance::sum('total_spent');

        return view('admin.finances.index', compact(
            'finances',
            'years',
            'categories',
            'totalReports',
            'totalBudgetSum',
            'totalSpentSum'
        ));
    }

    public function create()
    {
        $categories = [
            'BOS Reguler',
            'BOS Kinerja',
            'RKAS / RAPBS',
            'Bantuan Komite & CSR',
            'BOSDA / Pemda',
        ];

        $currentYear = (int) date('Y');
        $availableYears = range($currentYear + 1, $currentYear - 4);

        return view('admin.finances.create', compact('categories', 'availableYears'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'fiscal_year' => 'required|string|max:10',
            'period' => 'nullable|string|max:255',
            'category' => 'required|string|max:255',
            'total_budget' => 'nullable|numeric|min:0',
            'total_spent' => 'nullable|numeric|min:0',
            'description' => 'nullable|string',
            'content' => 'nullable|string',
            'file_pdf' => 'nullable|file|mimes:pdf|max:20480',
            'is_published' => 'nullable|boolean',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $validated['slug'] = Str::slug($validated['title']);
        $validated['is_published'] = $request->boolean('is_published');

        if ($request->hasFile('file_pdf')) {
            $validated['file_url'] = $request->file('file_pdf')->store('finances', 'public');
        }
        unset($validated['file_pdf']);

        SchoolFinance::create($validated);

        return redirect()->route('admin.finances.index')
            ->with('success', 'Laporan keuangan berhasil ditambahkan.');
    }

    public function edit(SchoolFinance $finance)
    {
        $categories = [
            'BOS Reguler',
            'BOS Kinerja',
            'RKAS / RAPBS',
            'Bantuan Komite & CSR',
            'BOSDA / Pemda',
        ];

        $currentYear = (int) date('Y');
        $availableYears = range($currentYear + 1, $currentYear - 4);

        return view('admin.finances.edit', compact('finance', 'categories', 'availableYears'));
    }

    public function update(Request $request, SchoolFinance $finance)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'fiscal_year' => 'required|string|max:10',
            'period' => 'nullable|string|max:255',
            'category' => 'required|string|max:255',
            'total_budget' => 'nullable|numeric|min:0',
            'total_spent' => 'nullable|numeric|min:0',
            'description' => 'nullable|string',
            'content' => 'nullable|string',
            'file_pdf' => 'nullable|file|mimes:pdf|max:20480',
            'is_published' => 'nullable|boolean',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $validated['slug'] = Str::slug($validated['title']);
        $validated['is_published'] = $request->boolean('is_published');

        if ($request->hasFile('file_pdf')) {
            if ($finance->file_url && Storage::disk('public')->exists($finance->file_url)) {
                Storage::disk('public')->delete($finance->file_url);
            }
            $validated['file_url'] = $request->file('file_pdf')->store('finances', 'public');
        } elseif ($request->boolean('remove_pdf')) {
            if ($finance->file_url && Storage::disk('public')->exists($finance->file_url)) {
                Storage::disk('public')->delete($finance->file_url);
            }
            $validated['file_url'] = null;
        }
        unset($validated['file_pdf']);

        $finance->update($validated);

        return redirect()->route('admin.finances.index')
            ->with('success', 'Laporan keuangan berhasil diperbarui.');
    }

    public function destroyPdf(SchoolFinance $finance)
    {
        if ($finance->file_url && Storage::disk('public')->exists($finance->file_url)) {
            Storage::disk('public')->delete($finance->file_url);
        }

        $finance->update(['file_url' => null]);

        return back()->with('success', 'Berkas PDF laporan berhasil dihapus.');
    }

    public function destroy(SchoolFinance $finance)
    {
        if ($finance->file_url && Storage::disk('public')->exists($finance->file_url)) {
            Storage::disk('public')->delete($finance->file_url);
        }

        $finance->delete();

        return redirect()->route('admin.finances.index')
            ->with('success', 'Laporan keuangan berhasil dihapus.');
    }
}
