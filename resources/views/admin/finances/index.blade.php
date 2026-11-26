@extends('layouts.admin')
@section('title', 'Manajemen Transparansi Keuangan')
@section('content')

<!-- Header Section -->
<div class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-4 mb-6">
    <div>
        <div class="flex items-center gap-2 mb-1">
            <span class="inline-flex items-center gap-1.5 px-2.5 py-0.5 rounded-full text-[11px] font-bold bg-emerald-50 text-emerald-700 border border-emerald-200/60">
                <i class="fas fa-coins text-xs"></i> Akuntabilitas Keuangan
            </span>
            <span class="text-xs text-slate-400 font-semibold">• Total {{ $finances->total() }} Dokumen Terdata</span>
        </div>
        <h3 class="text-xl sm:text-2xl font-black text-slate-900 tracking-tight">Transparansi Keuangan Sekolah</h3>
        <p class="text-xs sm:text-sm text-slate-400 mt-0.5">Kelola laporan realisasi BOS, RKAS/RAPBS, dan transparansi anggaran publik</p>
    </div>
    
    <a href="{{ route('admin.finances.create') }}" class="inline-flex items-center justify-center gap-2 bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-700 hover:to-teal-700 text-white text-xs font-bold px-5 py-2.5 rounded-xl shadow-md shadow-emerald-500/20 hover:scale-[1.02] transition-all">
        <i class="fas fa-plus text-xs"></i>
        <span>Tambah Laporan Keuangan</span>
    </a>
</div>

<!-- Financial Summary KPIs -->
<div class="grid grid-cols-1 sm:grid-cols-3 gap-5 mb-6">
    <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm">
        <div class="flex items-center justify-between text-xs text-slate-400 font-bold uppercase mb-2">
            <span>Total Dokumen</span>
            <div class="h-8 w-8 rounded-lg bg-sky-50 text-sky-600 flex items-center justify-center text-xs">
                <i class="fas fa-file-invoice"></i>
            </div>
        </div>
        <div class="text-2xl font-black text-slate-900">{{ $totalReports }} Laporan</div>
        <p class="text-[11px] text-slate-400 mt-1">Tersimpan dalam database</p>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm">
        <div class="flex items-center justify-between text-xs text-slate-400 font-bold uppercase mb-2">
            <span>Akumulasi Pagu Tercatat</span>
            <div class="h-8 w-8 rounded-lg bg-emerald-50 text-emerald-600 flex items-center justify-center text-xs">
                <i class="fas fa-wallet"></i>
            </div>
        </div>
        <div class="text-xl font-mono font-black text-slate-900">Rp {{ number_format($totalBudgetSum, 0, ',', '.') }}</div>
        <p class="text-[11px] text-slate-400 mt-1">Seluruh tahun anggaran</p>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200/80 p-5 shadow-sm">
        <div class="flex items-center justify-between text-xs text-slate-400 font-bold uppercase mb-2">
            <span>Akumulasi Realisasi Belanja</span>
            <div class="h-8 w-8 rounded-lg bg-teal-50 text-teal-600 flex items-center justify-center text-xs">
                <i class="fas fa-chart-line"></i>
            </div>
        </div>
        <div class="text-xl font-mono font-black text-emerald-600">Rp {{ number_format($totalSpentSum, 0, ',', '.') }}</div>
        <p class="text-[11px] text-slate-400 mt-1">Realisasi penggunaan dana terdata</p>
    </div>
</div>

<!-- ========================================================================= -->
<!-- PANDUAN & REKOMENDASI UNTUK OPERATOR SEKOLAH / ADMIN                      -->
<!-- ========================================================================= -->
<div class="bg-gradient-to-r from-slate-900 to-sky-950 text-white rounded-3xl p-6 sm:p-7 mb-6 shadow-md" x-data="{ openGuide: false }">
    <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
        <div class="flex items-center gap-3.5">
            <div class="h-10 w-10 rounded-2xl bg-amber-400/20 text-amber-400 flex items-center justify-center text-lg flex-shrink-0">
                <i class="fas fa-shield-halved"></i>
            </div>
            <div>
                <h4 class="font-extrabold text-sm sm:text-base text-white">Panduan Regulasi: Apa yang Boleh & Dilarang Dipublikasikan?</h4>
                <p class="text-xs text-slate-300 mt-0.5">Kepatuhan UU KIP No. 14/2008, UU PDP No. 27/2022 & Juknis BOS Kemendikbud</p>
            </div>
        </div>
        <button type="button" @click="openGuide = !openGuide" class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-white/10 hover:bg-white/20 text-white text-xs font-bold transition">
            <span x-text="openGuide ? 'Tutup Panduan' : 'Buka Panduan Rekomendasi'"></span>
            <i class="fas fa-chevron-down text-[10px] transition-transform" :class="openGuide ? 'rotate-180' : ''"></i>
        </button>
    </div>

    <div x-show="openGuide" x-transition class="mt-6 pt-6 border-t border-white/10 grid grid-cols-1 md:grid-cols-2 gap-6 text-xs" style="display: none;">
        <div class="bg-white/5 rounded-2xl p-4 border border-emerald-500/30">
            <div class="flex items-center gap-2 text-emerald-400 font-bold text-xs uppercase tracking-wider mb-2.5">
                <i class="fas fa-check-circle"></i> BOLEH & WAJIB Dipublikasikan (Terbuka):
            </div>
            <ul class="space-y-2 text-slate-300 leading-relaxed">
                <li>• <strong>Ringkasan RKAS / RAPBS:</strong> Pagu anggaran pendapatan & estimasi belanja per standar program.</li>
                <li>• <strong>Realisasi Dana BOS (Format K-7):</strong> Serapan per tahap dalam bentuk agregat komponen (buku, ATK, pemeliharaan gedung, dsb).</li>
                <li>• <strong>Rekap Hibah / CSR Komite:</strong> Nominal agregat sumbangan suka rela serta wujud fisik pemanfaatannya.</li>
                <li>• <strong>Opini Hasil Audit:</strong> Predikat WTP dari Inspektorat/BPK dan bukti sinkronisasi ARKAS.</li>
                <li>• <strong>Kebijakan Bebas Pungutan:</strong> Maklumat bahwa SDN bebas biaya SPP dan anti-pungli.</li>
            </ul>
        </div>

        <div class="bg-white/5 rounded-2xl p-4 border border-rose-500/30">
            <div class="flex items-center gap-2 text-rose-400 font-bold text-xs uppercase tracking-wider mb-2.5">
                <i class="fas fa-ban"></i> DILARANG Dipublikasikan (Rahasia / Dilindungi):
            </div>
            <ul class="space-y-2 text-slate-300 leading-relaxed">
                <li>• <strong>Slip Gaji / Honor Personal Guru:</strong> Privasi penghasilan individu, NIK, dan nomor rekening pribadi guru/staf dilindungi UU PDP.</li>
                <li>• <strong>Data Rekening & Status Kemiskinan Siswa:</strong> Nomor rekening SimPel siswa penerima PIP dilarang disebar terbuka demi martabat anak.</li>
                <li>• <strong>Kredensial Bank Sekolah:</strong> PIN, password internet banking giro sekolah, spesimen tanda tangan, dan token bendahara.</li>
                <li>• <strong>Dokumen Penawaran Rahasia Rekanan:</strong> Data KTP dan NPWP pribadi pihak ketiga / rekanan toko.</li>
            </ul>
        </div>
    </div>
</div>

<!-- Search & Filter Bar Card -->
<div class="bg-white rounded-2xl border border-slate-200/80 p-4 mb-6 shadow-sm">
    <form method="GET" action="{{ route('admin.finances.index') }}" class="flex flex-col sm:flex-row items-stretch sm:items-center justify-between gap-3">
        <div class="flex flex-1 flex-wrap items-center gap-3">
            <div class="relative flex-1 min-w-[200px] max-w-sm">
                <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                    <i class="fas fa-search text-xs"></i>
                </div>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari judul laporan keuangan..." class="w-full pl-9 pr-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50/50 text-xs focus:bg-white focus:border-sky-500 focus:ring-4 focus:ring-sky-500/10 transition-all placeholder:text-slate-400">
            </div>

            <select name="year" onchange="this.form.submit()" class="px-3.5 py-2.5 rounded-xl border border-slate-200 bg-slate-50/50 text-xs font-bold text-slate-700 focus:bg-white focus:border-sky-500 transition">
                <option value="">Semua Tahun</option>
                @foreach($years as $yr)
                    <option value="{{ $yr }}" {{ request('year') == $yr ? 'selected' : '' }}>TA {{ $yr }}</option>
                @endforeach
            </select>

            <select name="category" onchange="this.form.submit()" class="px-3.5 py-2.5 rounded-xl border border-slate-200 bg-slate-50/50 text-xs font-bold text-slate-700 focus:bg-white focus:border-sky-500 transition">
                <option value="">Semua Kategori</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat }}" {{ request('category') === $cat ? 'selected' : '' }}>{{ $cat }}</option>
                @endforeach
            </select>

            <button type="submit" class="bg-slate-900 hover:bg-slate-800 text-white text-xs font-bold px-5 py-2.5 rounded-xl transition shadow-sm">
                Filter
            </button>
        </div>

        @if(request('search') || request('year') || request('category'))
            <a href="{{ route('admin.finances.index') }}" class="inline-flex items-center justify-center gap-1.5 px-3.5 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-slate-600 text-xs font-bold transition">
                <i class="fas fa-rotate-left text-[11px]"></i> Reset
            </a>
        @endif
    </form>
</div>

<!-- Table Card -->
<div class="bg-white rounded-3xl border border-slate-200/80 overflow-hidden shadow-sm">
    <div class="overflow-x-auto">
        <table class="w-full text-left text-sm">
            <thead>
                <tr class="bg-slate-50/80 text-[11px] font-bold uppercase tracking-wider text-slate-400 border-b border-slate-100">
                    <th class="px-6 py-4">Judul Dokumen Keuangan</th>
                    <th class="px-6 py-4">Kategori & TA</th>
                    <th class="px-6 py-4 text-right">Pagu / Realisasi</th>
                    <th class="px-6 py-4 text-center">Serapan</th>
                    <th class="px-6 py-4 text-center">Lampiran</th>
                    <th class="px-6 py-4">Status</th>
                    <th class="px-6 py-4 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-slate-700">
                @forelse($finances ?? [] as $finance)
                <tr class="hover:bg-slate-50/70 transition duration-150">
                    <td class="px-6 py-4">
                        <div class="flex items-center gap-3">
                            <div class="h-10 w-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-sm font-bold flex-shrink-0">
                                <i class="fas fa-file-invoice-dollar"></i>
                            </div>
                            <div>
                                <h4 class="font-bold text-slate-900 text-sm hover:text-emerald-600 transition">{{ $finance->title }}</h4>
                                @if($finance->period)
                                    <p class="text-xs text-slate-400 mt-0.5">{{ $finance->period }}</p>
                                @endif
                            </div>
                        </div>
                    </td>
                    <td class="px-6 py-4 text-xs">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full font-bold bg-sky-50 text-sky-700 border border-sky-200">
                            {{ $finance->category }}
                        </span>
                        <span class="block text-slate-400 font-bold mt-1">TA {{ $finance->fiscal_year }}</span>
                    </td>
                    <td class="px-6 py-4 text-xs text-right font-mono">
                        <div class="font-bold text-slate-800">Rp {{ number_format($finance->total_budget ?? 0, 0, ',', '.') }}</div>
                        <div class="text-emerald-600 font-semibold mt-0.5">Rp {{ number_format($finance->total_spent ?? 0, 0, ',', '.') }}</div>
                    </td>
                    <td class="px-6 py-4 text-center">
                        <span class="inline-flex items-center px-2 py-0.5 rounded-full text-xs font-bold {{ $finance->percentage_spent >= 90 ? 'bg-emerald-50 text-emerald-700' : 'bg-amber-50 text-amber-700' }}">
                            {{ $finance->percentage_spent }}%
                        </span>
                    </td>
                    <td class="px-6 py-4 text-center">
                        @if($finance->file_url)
                            <a href="{{ asset('storage/' . $finance->file_url) }}" target="_blank" class="inline-flex items-center gap-1 text-xs font-bold text-rose-600 hover:text-rose-700" title="Unduh Berkas PDF">
                                <i class="fas fa-file-pdf"></i>
                                <span>PDF</span>
                            </a>
                        @else
                            <span class="text-xs text-slate-300">-</span>
                        @endif
                    </td>
                    <td class="px-6 py-4 text-xs">
                        <span class="inline-flex items-center gap-1 px-2.5 py-1 text-[11px] font-bold rounded-full {{ $finance->is_published ? 'bg-emerald-50 text-emerald-700 border border-emerald-200' : 'bg-amber-50 text-amber-700 border border-amber-200' }}">
                            <span class="h-1.5 w-1.5 rounded-full {{ $finance->is_published ? 'bg-emerald-500' : 'bg-amber-500' }}"></span>
                            <span>{{ $finance->is_published ? 'Publik' : 'Draft' }}</span>
                        </span>
                    </td>
                    <td class="px-6 py-4 text-center">
                        <div class="flex items-center justify-center gap-2">
                            <a href="{{ route('public.finances.show', $finance->slug) }}" target="_blank" class="h-8 w-8 rounded-xl bg-slate-100 text-slate-600 hover:bg-slate-200 flex items-center justify-center transition duration-200" title="Pratinjau Publik">
                                <i class="fas fa-eye text-xs"></i>
                            </a>
                            <a href="{{ route('admin.finances.edit', $finance) }}" class="h-8 w-8 rounded-xl bg-sky-50 text-sky-600 hover:bg-sky-500 hover:text-white flex items-center justify-center transition duration-200" title="Edit Laporan">
                                <i class="fas fa-edit text-xs"></i>
                            </a>
                            <form method="POST" action="{{ route('admin.finances.destroy', $finance) }}" class="inline" onsubmit="return confirmDelete(event, 'Hapus laporan keuangan ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="h-8 w-8 rounded-xl bg-rose-50 text-rose-600 hover:bg-rose-500 hover:text-white flex items-center justify-center transition duration-200" title="Hapus Laporan">
                                    <i class="fas fa-trash text-xs"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" class="px-6 py-14 text-center text-slate-400">
                        <div class="h-14 w-14 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-2xl mx-auto mb-3">
                            <i class="fas fa-file-invoice-dollar"></i>
                        </div>
                        <h4 class="text-sm font-bold text-slate-700">Belum ada data laporan keuangan</h4>
                        <p class="text-xs text-slate-400 mt-1">Tambahkan ringkasan RKAS atau laporan realisasi BOS berkala.</p>
                        <div class="mt-4">
                            <a href="{{ route('admin.finances.create') }}" class="inline-flex items-center gap-1.5 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold px-4 py-2 rounded-xl transition shadow-sm">
                                <i class="fas fa-plus"></i> Tambah Laporan Baru
                            </a>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="mt-6">
    {{ $finances->links() }}
</div>

@endsection
