@extends('layouts.admin')
@section('title', 'Export Rekap Data PPDB')

@section('content')
<div class="max-w-2xl mx-auto">
    <!-- Tombol Kembali -->
    <a href="{{ route('admin.ppdb.registrations.index') }}" class="inline-flex items-center gap-2.5 text-xs font-bold text-slate-500 hover:text-blue-600 mb-6 transition group">
        <div class="h-8 w-8 rounded-xl bg-white border border-slate-200 group-hover:border-blue-300 flex items-center justify-center text-slate-600 group-hover:text-blue-600 shadow-xs transition">
            <i class="fas fa-arrow-left text-xs group-hover:-translate-x-0.5 transition-transform"></i>
        </div>
        <span>Kembali ke Data Pendaftar PPDB</span>
    </a>

    <!-- Header Section Card -->
    <div class="bg-white rounded-2xl border border-slate-200/80 p-6 sm:p-8 shadow-xs">
        <div class="flex items-center gap-3 mb-3">
            <div class="h-12 w-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xl flex-shrink-0 shadow-xs border border-emerald-100">
                <i class="fas fa-file-excel"></i>
            </div>
            <div>
                <div class="flex items-center gap-2">
                    <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200/60">
                        <i class="fas fa-download text-[10px]"></i> Format .XLSX
                    </span>
                    <span class="text-xs text-slate-400 font-medium">• Total {{ $totalRegistrations ?? \App\Models\PpdbRegistration::count() }} Pendaftar</span>
                </div>
                <h2 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight mt-1">Export Rekap Data PPDB</h2>
            </div>
        </div>
        
        <p class="text-xs sm:text-sm text-slate-500 leading-relaxed">
            Unduh seluruh data formulir pendaftaran calon siswa baru dalam format Microsoft Excel (.xlsx). NIK, NISN, dan nomor telepon otomatis diformat teks sehingga tidak akan rusak atau berubah format di Excel.
        </p>

        @if($errors->any())
            <div class="mt-4 p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-700 text-xs">
                <div class="flex items-center gap-2 font-bold mb-1">
                    <i class="fas fa-exclamation-circle text-rose-500"></i>
                    <span>Terdapat kendala:</span>
                </div>
                <ul class="list-disc list-inside space-y-0.5 text-slate-600">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Form Export -->
        <form method="POST" action="{{ route('admin.ppdb.export.download') }}" data-no-loading class="mt-6 space-y-5">
            @csrf
            
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                    Pilih Gelombang PPDB
                </label>
                <div class="relative">
                    <select name="wave_id" class="w-full py-3 pl-3.5 pr-10 rounded-xl border border-slate-200 bg-slate-50/50 text-xs sm:text-sm font-semibold text-slate-800 focus:bg-white focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 transition">
                        <option value="">Semua Gelombang (Seluruh Periode Pendaftaran)</option>
                        @foreach($waves ?? [] as $wave)
                            <option value="{{ $wave->id }}">
                                {{ $wave->name }} ({{ $wave->start_date->format('d/m/Y') }} - {{ $wave->end_date->format('d/m/Y') }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <p class="text-[11px] text-slate-400 mt-1.5">Biarkan opsi "Semua Gelombang" untuk merekap seluruh calon siswa dari semua gelombang.</p>
            </div>

            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">
                    Status Seleksi
                </label>
                <div class="relative">
                    <select name="status" class="w-full py-3 pl-3.5 pr-10 rounded-xl border border-slate-200 bg-slate-50/50 text-xs sm:text-sm font-semibold text-slate-800 focus:bg-white focus:border-emerald-500 focus:ring-4 focus:ring-emerald-500/10 transition">
                        <option value="">Semua Status Seleksi</option>
                        <option value="draft">Draft (Belum Submit)</option>
                        <option value="submitted">Terkirim (Menunggu Verifikasi Berkas)</option>
                        <option value="document_review">Review Dokumen Sedang Berjalan</option>
                        <option value="document_revision">Perlu Revisi Dokumen</option>
                        <option value="scheduled_test">Dijadwalkan Tes</option>
                        <option value="passed_test">Lulus Tes Seleksi</option>
                        <option value="failed_test">Tidak Lulus Tes</option>
                        <option value="accepted">Diterima</option>
                        <option value="rejected">Ditolak</option>
                    </select>
                </div>
                <p class="text-[11px] text-slate-400 mt-1.5">Filter data pendaftar berdasarkan status seleksi/tahap berkas.</p>
            </div>

            <div class="pt-4 border-t border-slate-100 flex flex-col sm:flex-row items-center gap-3">
                <button type="submit" class="w-full sm:w-auto inline-flex items-center justify-center gap-2.5 bg-emerald-600 hover:bg-emerald-700 text-white text-xs sm:text-sm font-bold px-6 py-3 rounded-xl shadow-md shadow-emerald-600/20 hover:scale-[1.01] active:scale-[0.99] transition cursor-pointer">
                    <i class="fas fa-file-excel text-sm"></i>
                    <span>Download Rekap Excel</span>
                </button>
                <a href="{{ route('admin.ppdb.registrations.index') }}" class="w-full sm:w-auto inline-flex items-center justify-center gap-2 px-5 py-3 rounded-xl border border-slate-200 text-slate-600 hover:text-slate-900 hover:bg-slate-50 text-xs sm:text-sm font-bold transition">
                    <i class="fas fa-times text-xs"></i>
                    <span>Batal</span>
                </a>
            </div>
        </form>
    </div>
</div>
@endsection
