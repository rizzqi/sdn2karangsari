<?php

namespace App\Http\Controllers\Admin\Ppdb;

use App\Http\Controllers\Controller;
use App\Models\PpdbWave;
use Illuminate\Http\Request;

class WaveController extends Controller
{
    public function index()
    {
        $waves = PpdbWave::withCount('registrations')
            ->latest()
            ->paginate(12);

        return view('admin.ppdb.waves.index', compact('waves'));
    }

    public function create()
    {
        return view('admin.ppdb.waves.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'is_active' => 'nullable|boolean',
            'quota_total' => 'required|integer|min:1',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        PpdbWave::create($validated);

        return redirect()->route('admin.ppdb.waves.index')
            ->with('success', 'Gelombang PPDB berhasil dibuat.');
    }

    public function edit(PpdbWave $wave)
    {
        return view('admin.ppdb.waves.edit', compact('wave'));
    }

    public function update(Request $request, PpdbWave $wave)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'is_active' => 'nullable|boolean',
            'quota_total' => 'required|integer|min:1',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        $wave->update($validated);

        return redirect()->route('admin.ppdb.waves.index')
            ->with('success', 'Gelombang PPDB berhasil diperbarui.');
    }

    public function destroy(PpdbWave $wave)
    {
        $wave->delete();

        return redirect()->route('admin.ppdb.waves.index')
            ->with('success', 'Gelombang PPDB berhasil dihapus.');
    }
}
