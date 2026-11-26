<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Curriculum;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CurriculumController extends Controller
{
    public function index(Request $request)
    {
        $query = Curriculum::query();

        if ($search = $request->input('search')) {
            $query->where('name', 'like', "%{$search}%");
        }

        $curriculums = $query->sorted()->paginate(12)->withQueryString();

        return view('admin.curriculums.index', compact('curriculums'));
    }

    public function create()
    {
        return view('admin.curriculums.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'content' => 'nullable|string',
            'is_published' => 'nullable|boolean',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $validated['slug'] = Str::slug($validated['name']);
        $validated['is_published'] = $request->boolean('is_published');

        Curriculum::create($validated);

        return redirect()->route('admin.curriculums.index')
            ->with('success', 'Kurikulum berhasil dibuat.');
    }

    public function edit(Curriculum $curriculum)
    {
        return view('admin.curriculums.edit', compact('curriculum'));
    }

    public function update(Request $request, Curriculum $curriculum)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'content' => 'nullable|string',
            'is_published' => 'nullable|boolean',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $validated['slug'] = Str::slug($validated['name']);
        $validated['is_published'] = $request->boolean('is_published');

        $curriculum->update($validated);

        return redirect()->route('admin.curriculums.index')
            ->with('success', 'Kurikulum berhasil diperbarui.');
    }

    public function destroy(Curriculum $curriculum)
    {
        $curriculum->delete();

        return redirect()->route('admin.curriculums.index')
            ->with('success', 'Kurikulum berhasil dihapus.');
    }
}
