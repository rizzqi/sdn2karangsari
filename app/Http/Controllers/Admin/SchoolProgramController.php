<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\SchoolProgram;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class SchoolProgramController extends Controller
{
    public function index(Request $request)
    {
        $query = SchoolProgram::query();

        if ($search = $request->input('search')) {
            $query->where('name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%");
        }

        if ($category = $request->input('category')) {
            $query->byCategory($category);
        }

        $programs = $query->sorted()->paginate(12)->withQueryString();

        $categories = [
            'Program Unggulan',
            'Pembiasaan Karakter',
            'Program Akademik',
            'Lingkungan & Adiwiyata',
            'Kemitraan & Parenting',
        ];

        return view('admin.programs.index', compact('programs', 'categories'));
    }

    public function create()
    {
        $categories = [
            'Program Unggulan',
            'Pembiasaan Karakter',
            'Program Akademik',
            'Lingkungan & Adiwiyata',
            'Kemitraan & Parenting',
        ];

        return view('admin.programs.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'target_audience' => 'nullable|string|max:255',
            'schedule_info' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'content' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:3072',
            'is_published' => 'nullable|boolean',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $validated['slug'] = Str::slug($validated['name']);
        $validated['is_published'] = $request->boolean('is_published');

        if ($request->hasFile('image')) {
            $validated['image'] = $request->file('image')->store('programs', 'public');
        }

        SchoolProgram::create($validated);

        return redirect()->route('admin.programs.index')
            ->with('success', 'Program sekolah berhasil ditambahkan.');
    }

    public function edit(SchoolProgram $program)
    {
        $categories = [
            'Program Unggulan',
            'Pembiasaan Karakter',
            'Program Akademik',
            'Lingkungan & Adiwiyata',
            'Kemitraan & Parenting',
        ];

        return view('admin.programs.edit', compact('program', 'categories'));
    }

    public function update(Request $request, SchoolProgram $program)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'target_audience' => 'nullable|string|max:255',
            'schedule_info' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'content' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:3072',
            'is_published' => 'nullable|boolean',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $validated['slug'] = Str::slug($validated['name']);
        $validated['is_published'] = $request->boolean('is_published');

        if ($request->hasFile('image')) {
            if ($program->image && Storage::disk('public')->exists($program->image)) {
                Storage::disk('public')->delete($program->image);
            }
            $validated['image'] = $request->file('image')->store('programs', 'public');
        } elseif ($request->boolean('remove_image')) {
            if ($program->image && Storage::disk('public')->exists($program->image)) {
                Storage::disk('public')->delete($program->image);
            }
            $validated['image'] = null;
        }

        $program->update($validated);

        return redirect()->route('admin.programs.index')
            ->with('success', 'Program sekolah berhasil diperbarui.');
    }

    public function destroy(SchoolProgram $program)
    {
        if ($program->image && Storage::disk('public')->exists($program->image)) {
            Storage::disk('public')->delete($program->image);
        }

        $program->delete();

        return redirect()->route('admin.programs.index')
            ->with('success', 'Program sekolah berhasil dihapus.');
    }
}
