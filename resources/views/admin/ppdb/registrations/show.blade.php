@extends('layouts.admin')
@section('title', 'Detail Pendaftar PPDB')
@section('content')
<div class="flex items-center justify-between mb-8">
    <div>
        <h3 class="text-xl font-black text-slate-900">Detail Pendaftaran: <span class="font-mono text-sky-600">{{ $registration->registration_number }}</span></h3>
        <p class="text-xs text-slate-400 mt-0.5">Informasi formulir dan berkas calon peserta didik baru</p>
    </div>
    <a href="{{ route('admin.ppdb.registrations.index') }}" class="inline-flex items-center gap-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold px-4 py-2.5 rounded-2xl transition">
        <i class="fas fa-arrow-left text-[10px]"></i> Kembali ke Daftar
    </a>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <div class="lg:col-span-2 space-y-6">
        <!-- Data Calon Siswa -->
        <div class="bg-white rounded-3xl border border-slate-100 shadow-sm p-6 sm:p-8">
            <div class="flex items-center gap-3.5 mb-5 pb-3 border-b border-slate-100">
                <div class="h-9 w-9 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center text-sm">
                    <i class="fas fa-user-graduate"></i>
                </div>
                <h4 class="text-base font-black text-slate-900">Data Pribadi Calon Siswa</h4>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5 text-sm">
                <div>
                    <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400 block mb-1">Nama Lengkap</span>
                    <p class="font-bold text-slate-900">{{ $registration->full_name }}</p>
                </div>
                <div>
                    <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400 block mb-1">NIK</span>
                    <p class="font-mono font-bold text-slate-900">{{ $registration->nik ?? '-' }}</p>
                </div>
                <div>
                    <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400 block mb-1">Tempat, Tanggal Lahir</span>
                    <p class="font-medium text-slate-800">{{ $registration->birth_place ?? '-' }}, {{ $registration->birth_date?->format('d M Y') ?? '-' }}</p>
                </div>
                <div>
                    <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400 block mb-1">Jenis Kelamin</span>
                    <p class="font-medium text-slate-800">{{ $registration->gender ?? '-' }}</p>
                </div>
                <div>
                    <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400 block mb-1">Agama</span>
                    <p class="font-medium text-slate-800">{{ $registration->religion ?? '-' }}</p>
                </div>
                <div>
                    <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400 block mb-1">Alamat Domisili</span>
                    <p class="font-medium text-slate-800 leading-relaxed">{{ $registration->address ?? '-' }}</p>
                </div>
            </div>
        </div>

        <!-- Data Orang Tua -->
        <div class="bg-white rounded-3xl border border-slate-100 shadow-sm p-6 sm:p-8">
            <div class="flex items-center gap-3.5 mb-5 pb-3 border-b border-slate-100">
                <div class="h-9 w-9 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-sm">
                    <i class="fas fa-users"></i>
                </div>
                <h4 class="text-base font-black text-slate-900">Data Orang Tua / Wali</h4>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5 text-sm">
                <div>
                    <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400 block mb-1">Nama Ayah</span>
                    <p class="font-bold text-slate-900">{{ $registration->father_name ?? '-' }}</p>
                </div>
                <div>
                    <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400 block mb-1">Pekerjaan Ayah</span>
                    <p class="font-medium text-slate-800">{{ $registration->father_job ?? '-' }}</p>
                </div>
                <div>
                    <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400 block mb-1">Nama Ibu</span>
                    <p class="font-bold text-slate-900">{{ $registration->mother_name ?? '-' }}</p>
                </div>
                <div>
                    <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400 block mb-1">Pekerjaan Ibu</span>
                    <p class="font-medium text-slate-800">{{ $registration->mother_job ?? '-' }}</p>
                </div>
                <div>
                    <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400 block mb-1">Nomor Telepon / WhatsApp</span>
                    <div class="flex flex-wrap items-center gap-2">
                        <p class="font-bold text-slate-900 font-mono text-sm">{{ $registration->phone ?? '-' }}</p>
                    </div>
                    @if($registration->phone)
                        @php $waNum = \App\Services\WhatsAppService::formatPhone($registration->phone); @endphp
                        <a href="https://wa.me/{{ $waNum }}?text={{ urlencode('Halo Ayah/Bunda dari ananda ' . $registration->full_name . ', terkait pendaftaran PPDB di SDN 2 Karangsari...') }}" target="_blank" class="inline-flex items-center gap-1.5 text-xs text-emerald-600 hover:text-emerald-700 font-bold mt-2 bg-emerald-50 px-2.5 py-1 rounded-lg hover:bg-emerald-100 transition">
                            <i class="fab fa-whatsapp text-sm"></i> Hubungi via WhatsApp
                        </a>
                    @endif
                </div>
            </div>
        </div>

        <!-- Asal Sekolah -->
        <div class="bg-white rounded-3xl border border-slate-100 shadow-sm p-6 sm:p-8">
            <div class="flex items-center gap-3.5 mb-5 pb-3 border-b border-slate-100">
                <div class="h-9 w-9 rounded-xl bg-purple-50 text-purple-600 flex items-center justify-center text-sm">
                    <i class="fas fa-school"></i>
                </div>
                <h4 class="text-base font-black text-slate-900">Data Sekolah Asal</h4>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5 text-sm">
                <div>
                    <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400 block mb-1">Sekolah Asal (TK/RA)</span>
                    <p class="font-bold text-slate-900">{{ $registration->previous_school ?? '-' }}</p>
                </div>
                <div>
                    <span class="text-[11px] font-bold uppercase tracking-wider text-slate-400 block mb-1">Tahun Lulus</span>
                    <p class="font-medium text-slate-800">{{ $registration->graduation_year ?? '-' }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Sidebar Verifikasi & Dokumen -->
    <div class="space-y-6">
        
        <!-- Dokumen Berkas -->
        <div class="bg-white rounded-3xl border border-slate-100 shadow-sm p-6">
            <div class="flex items-center gap-3.5 mb-5 pb-3 border-b border-slate-100">
                <div class="h-9 w-9 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center text-sm">
                    <i class="fas fa-folder-open"></i>
                </div>
                <h4 class="text-base font-black text-slate-900">Dokumen Berkas</h4>
            </div>
            
            <div class="space-y-3">
                @forelse($registration->documents ?? [] as $document)
                <div class="p-4 bg-slate-50 rounded-2xl border border-slate-100">
                    <div class="flex items-center justify-between mb-2">
                        <div>
                            <p class="text-xs font-bold text-slate-900">{{ $document->documentType->name ?? 'Dokumen' }}</p>
                            <span class="text-[10px] text-slate-400 font-mono truncate block max-w-[150px]">{{ basename($document->file_path) }}</span>
                        </div>
                        <div class="flex items-center gap-2">
                            <a href="{{ asset('storage/' . $document->file_path) }}" target="_blank" class="h-8 px-3 rounded-xl bg-white border border-slate-200 text-sky-600 hover:bg-sky-50 text-xs font-bold flex items-center gap-1 shadow-sm transition">
                                <i class="fas fa-eye text-[10px]"></i> Buka
                            </a>
                        </div>
                    </div>

                    @if($document->verification_status !== 'approved')
                        <!-- Form terpisah tanpa nesting -->
                        <form method="POST" action="{{ route('admin.ppdb.documents.verify', $document) }}" class="mt-3 pt-2 border-t border-slate-200/60 flex items-center gap-3 text-xs">
                            @csrf
                            <label class="flex items-center gap-1.5 font-semibold text-emerald-700 cursor-pointer">
                                <input type="radio" name="verification_status" value="approved" class="text-emerald-600 focus:ring-emerald-500" required> Sah
                            </label>
                            <label class="flex items-center gap-1.5 font-semibold text-rose-700 cursor-pointer">
                                <input type="radio" name="verification_status" value="rejected" class="text-rose-600 focus:ring-rose-500" required> Tolak
                            </label>
                            <button type="submit" class="ml-auto bg-slate-800 hover:bg-slate-900 text-white text-[11px] font-bold px-3 py-1.5 rounded-xl transition">
                                Simpan
                            </button>
                        </form>
                    @else
                        <div class="mt-2 text-[11px] font-bold text-emerald-600 flex items-center gap-1">
                            <i class="fas fa-check-circle"></i> Berkas Terverifikasi Sah
                        </div>
                    @endif
                </div>
                @empty
                <p class="text-xs text-slate-400 text-center py-4">Belum ada dokumen yang diunggah.</p>
                @endforelse
            </div>
        </div>

        <!-- Update Status Pendaftaran -->
        <div class="bg-white rounded-3xl border border-slate-100 shadow-sm p-6">
            <div class="flex items-center gap-3.5 mb-5 pb-3 border-b border-slate-100">
                <div class="h-9 w-9 rounded-xl bg-sky-50 text-sky-600 flex items-center justify-center text-sm">
                    <i class="fas fa-sliders"></i>
                </div>
                <h4 class="text-base font-black text-slate-900">Ubah Status PPDB</h4>
            </div>

            <form method="POST" action="{{ route('admin.ppdb.registrations.updateStatus', $registration) }}" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">Pilih Status Baru</label>
                    <select name="status" class="w-full px-4 py-3 rounded-2xl border border-slate-200 bg-slate-50/50 text-xs font-bold text-slate-800 focus:border-sky-500 focus:bg-white focus:ring-4 focus:ring-sky-500/10 transition-all" required>
                        <option value="submitted" {{ $registration->status === 'submitted' ? 'selected' : '' }}>Terkirim</option>
                        <option value="document_review" {{ $registration->status === 'document_review' ? 'selected' : '' }}>Review Dokumen</option>
                        <option value="document_revision" {{ $registration->status === 'document_revision' ? 'selected' : '' }}>Revisi Dokumen</option>
                        <option value="accepted" {{ $registration->status === 'accepted' ? 'selected' : '' }}>Diterima (Lulus)</option>
                        <option value="rejected" {{ $registration->status === 'rejected' ? 'selected' : '' }}>Ditolak</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-2">Catatan Admin</label>
                    <textarea name="admin_note" rows="3" placeholder="Catatan untuk pendaftar..." class="w-full px-4 py-3 rounded-2xl border border-slate-200 bg-slate-50/50 text-xs focus:border-sky-500 focus:bg-white focus:ring-4 focus:ring-sky-500/10 transition-all">{{ old('admin_note', $registration->admin_note) }}</textarea>
                </div>
                <button type="submit" class="w-full inline-flex items-center justify-center gap-2 bg-gradient-to-r from-sky-500 to-blue-600 text-white text-xs font-bold py-3.5 rounded-2xl shadow-lg shadow-sky-500/20 transition">
                    <i class="fas fa-save"></i>
                    <span>Simpan Perubahan Status</span>
                </button>
            </form>
        </div>

        <!-- Riwayat Status Log -->
        <div class="bg-white rounded-3xl border border-slate-100 shadow-sm p-6">
            <h4 class="text-xs font-bold uppercase tracking-wider text-slate-700 mb-4">Riwayat Status</h4>
            <div class="space-y-3">
                @forelse($registration->statusLogs ?? [] as $log)
                <div class="border-l-2 border-sky-500 pl-3 py-1">
                    <p class="text-xs font-bold text-slate-900">
                        @if($log->from_status) {{ ucfirst($log->from_status) }} &rarr; @endif
                        <span>{{ ucfirst($log->to_status) }}</span>
                    </p>
                    @if($log->note)
                        <p class="text-[11px] text-slate-500 mt-0.5 italic">"{{ $log->note }}"</p>
                    @endif
                    <p class="text-[10px] text-slate-400 mt-1">{{ $log->created_at->format('d M Y, H:i') }}</p>
                </div>
                @empty
                <p class="text-xs text-slate-400">Belum ada riwayat status.</p>
                @endforelse
            </div>
        <!-- Audit Keamanan & Pelacak Perangkat (Anti-Spam) -->
        <div class="bg-white rounded-3xl border border-slate-100 shadow-sm p-6">
            <div class="flex items-center gap-3 mb-4 pb-2 border-b border-slate-100">
                <div class="h-8 w-8 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center text-xs">
                    <i class="fas fa-shield-halved"></i>
                </div>
                <h4 class="text-xs font-bold uppercase tracking-wider text-slate-700">Audit & Jejak Digital</h4>
            </div>

            <div class="space-y-3 text-xs">
                <div>
                    <span class="text-[10px] font-bold uppercase text-slate-400 block mb-0.5">Alamat IP Pendaftar</span>
                    <span class="font-mono font-bold text-slate-800 bg-slate-100 px-2 py-0.5 rounded-md">{{ $registration->ip_address ?? 'Tidak tercatat' }}</span>
                </div>
                <div>
                    <span class="text-[10px] font-bold uppercase text-slate-400 block mb-0.5">Waktu Submit</span>
                    <span class="text-slate-700 font-medium">{{ $registration->submitted_at?->format('d M Y, H:i:s') ?? '-' }}</span>
                </div>
                <div>
                    <span class="text-[10px] font-bold uppercase text-slate-400 block mb-0.5">Informasi Browser / Perangkat</span>
                    <p class="text-[11px] text-slate-500 font-mono break-all leading-relaxed bg-slate-50 p-2 rounded-xl border border-slate-100">
                        {{ $registration->user_agent ?? 'Standar Web' }}
                    </p>
                </div>
            </div>
        </div>

    </div>
</div>
@endsection

