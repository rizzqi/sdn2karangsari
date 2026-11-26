@extends('layouts.admin')
@section('title', 'Manajemen Guru & Staf')
@section('content')
<div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-4 mb-6">
    <div>
        <h3 class="text-xl font-black text-slate-900">Daftar Guru & Staf Pengajar</h3>
        <p class="text-xs text-slate-400 mt-0.5">Kelola data tenaga pendidik dan kependidikan sekolah</p>
    </div>
    <a href="{{ route('admin.teachers.create') }}" class="inline-flex items-center justify-center gap-2 bg-blue-600 hover:bg-blue-700 text-white text-xs font-semibold px-4 py-2.5 rounded-xl shadow-xs transition">
        <i class="fas fa-plus text-[10px]"></i>
        <span>Tambah Guru</span>
    </a>
</div>

<div class="bg-white rounded-3xl border border-slate-100 overflow-hidden shadow-sm">
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead>
                <tr class="bg-slate-50/80 text-[11px] font-bold uppercase tracking-wider text-slate-400 border-b border-slate-100">
                    <th class="px-6 py-4">Nama Lengkap</th>
                    <th class="px-6 py-4 font-mono">NIP</th>
                    <th class="px-6 py-4">Jabatan / Mata Pelajaran</th>
                    <th class="px-6 py-4">Status</th>
                    <th class="px-6 py-4 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-slate-700">
                @forelse($teachers ?? [] as $teacher)
                <tr class="hover:bg-slate-50/70 transition">
                    <td class="px-6 py-4 font-bold text-slate-900">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl overflow-hidden bg-slate-100 border border-slate-200 flex-shrink-0">
                                @if($teacher->photo)
                                    <img src="{{ asset('storage/' . $teacher->photo) }}" alt="" class="w-full h-full object-cover">
                                @else
                                    <div class="w-full h-full bg-emerald-50 text-emerald-600 flex items-center justify-center text-xs">
                                        <i class="fas fa-user-tie"></i>
                                    </div>
                                @endif
                            </div>
                            <span>{{ $teacher->name }}</span>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-xs font-mono text-slate-500">{{ $teacher->nip ?? '-' }}</td>
                    <td class="px-6 py-4 text-xs font-medium text-slate-700">
                        <span class="px-2.5 py-1 rounded-lg bg-emerald-50 text-emerald-700 border border-emerald-100 font-semibold">
                            {{ $teacher->position ?: ($teacher->subject ?: '-') }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-xs">
                        <span class="inline-flex items-center px-3 py-1 text-[11px] font-bold rounded-full {{ $teacher->is_active ? 'bg-emerald-100 text-emerald-800 border border-emerald-200' : 'bg-rose-100 text-rose-800 border border-rose-200' }}">
                            {{ $teacher->is_active ? 'Aktif' : 'Nonaktif' }}
                        </span>
                    </td>
                    <td class="px-6 py-4 text-center">
                        <div class="flex items-center justify-center gap-2">
                            <a href="{{ route('admin.teachers.edit', $teacher) }}" class="h-8 w-8 rounded-xl bg-sky-50 text-sky-600 hover:bg-sky-500 hover:text-white flex items-center justify-center transition" title="Edit">
                                <i class="fas fa-edit text-xs"></i>
                            </a>
                            <form method="POST" action="{{ route('admin.teachers.destroy', $teacher) }}" class="inline" onsubmit="return confirmDelete(event, 'Apakah Anda yakin ingin menghapus data guru ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="h-8 w-8 rounded-xl bg-rose-50 text-rose-600 hover:bg-rose-500 hover:text-white flex items-center justify-center transition" title="Hapus">
                                    <i class="fas fa-trash text-xs"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-6 py-12 text-center text-slate-400">
                        <i class="fas fa-chalkboard-teacher text-3xl mb-2 block text-slate-300"></i>
                        Belum ada data guru & staf.
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-6">
    {{ $teachers->links() }}
</div>
@endsection

