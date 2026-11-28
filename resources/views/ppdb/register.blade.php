@extends('layouts.app')

@section('title', 'Daftar PPDB - SDN 2 Karangsari')

@section('content')
<x-page-header
    title="Pendaftaran PPDB"
    eyebrow="Pendaftaran Online"
    :subtitle="'Gelombang: ' . $wave->name"
    maxWidth="max-w-4xl"
    :breadcrumbs="[
        ['label' => 'PPDB Online', 'url' => route('public.ppdb.landing')],
        ['label' => 'Formulir Pendaftaran'],
    ]"
/>

<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-14">
    <div class="mb-8">
        @php
            $steps = ['Data Siswa', 'Data Orang Tua', 'Sekolah Asal', 'Upload Dokumen', 'Preview'];
        @endphp
        <div class="bg-white rounded-xl border border-blue-100 p-4 sm:p-5">
            <div class="flex items-center justify-between overflow-x-auto pb-1">
                @foreach($steps as $index => $label)
                    @php $num = $index + 1; @endphp
                    <div class="flex items-center {{ !$loop->last ? 'flex-1' : '' }}">
                        <div class="flex flex-col items-center flex-shrink-0">
                            <div class="h-9 w-9 rounded-lg flex items-center justify-center font-bold text-xs transition-colors
                                {{ $num < $step ? 'bg-[#1E56B8] text-white' :
                                   ($num == $step ? 'bg-[#FFC21A] text-[#0B2A5B]' : 'bg-[#EEF4FF] text-slate-500 border border-blue-100') }}">
                                @if($num < $step)
                                    <i class="fas fa-check"></i>
                                @else
                                    {{ $num }}
                                @endif
                            </div>
                            <span class="text-[11px] mt-1.5 font-semibold text-center whitespace-nowrap {{ $num <= $step ? 'text-[#0B2A5B]' : 'text-slate-400' }} hidden sm:block">{{ $label }}</span>
                        </div>
                        @if(!$loop->last)
                            <div class="flex-1 h-0.5 mx-2 {{ $num < $step ? 'bg-[#1E56B8]' : 'bg-blue-100' }}"></div>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    @if($errors->any())
        <div class="bg-[#FFF9E6] border border-[#F3DF99] rounded-xl p-5 mb-6">
            <p class="font-bold text-[#0B2A5B] text-sm mb-2"><i class="fas fa-exclamation-triangle mr-1.5"></i> Mohon periksa kembali formulir Anda</p>
            <ul class="list-disc list-inside text-slate-700 text-xs sm:text-sm space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('public.ppdb.register.process') }}" method="POST" enctype="multipart/form-data" class="bg-white rounded-xl border border-blue-100 p-6 sm:p-8">
        @csrf
        <input type="hidden" name="step" value="{{ $step }}">
        <input type="text" name="system_security_check" style="display:none!important; position:absolute; left:-9999px;" tabindex="-1" autocomplete="off">
        @php $data = (array) $data; @endphp

        @if($step === 1)
            <div class="mb-6 pb-4 border-b border-blue-100">
                <h2 class="font-serif text-xl font-bold text-[#0B2A5B]">1. Data Calon Siswa</h2>
                <p class="text-slate-500 text-xs mt-0.5">Lengkapi identitas diri calon peserta didik sesuai dokumen kependudukan.</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="md:col-span-2">
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Nama Lengkap <span class="text-[#1E56B8]">*</span></label>
                    <input type="text" name="full_name" value="{{ old('full_name', $data['full_name'] ?? '') }}" placeholder="Nama lengkap sesuai akta" class="w-full rounded-lg border-blue-200 bg-white text-sm py-2.5 px-3.5 focus:border-[#1E56B8] focus:ring-2 focus:ring-[#1E56B8]/15" required>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">NIK <span class="text-[#1E56B8]">*</span></label>
                    <input type="text" name="nik" value="{{ old('nik', $data['nik'] ?? '') }}" maxlength="16" placeholder="16 digit NIK" class="w-full rounded-lg border-blue-200 bg-white text-sm py-2.5 px-3.5 focus:border-[#1E56B8] focus:ring-2 focus:ring-[#1E56B8]/15" required>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">NISN <span class="text-slate-400 font-normal">(Opsional)</span></label>
                    <input type="text" name="nisn" value="{{ old('nisn', $data['nisn'] ?? '') }}" placeholder="NISN (jika ada)" class="w-full rounded-lg border-blue-200 bg-white text-sm py-2.5 px-3.5 focus:border-[#1E56B8] focus:ring-2 focus:ring-[#1E56B8]/15">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Tempat Lahir <span class="text-[#1E56B8]">*</span></label>
                    <input type="text" name="birth_place" value="{{ old('birth_place', $data['birth_place'] ?? '') }}" placeholder="Kota kelahiran" class="w-full rounded-lg border-blue-200 bg-white text-sm py-2.5 px-3.5 focus:border-[#1E56B8] focus:ring-2 focus:ring-[#1E56B8]/15" required>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Tanggal Lahir <span class="text-[#1E56B8]">*</span></label>
                    <input type="date" name="birth_date" value="{{ old('birth_date', $data['birth_date'] ?? '') }}" class="w-full rounded-lg border-blue-200 bg-white text-sm py-2.5 px-3.5 focus:border-[#1E56B8] focus:ring-2 focus:ring-[#1E56B8]/15" required>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Jenis Kelamin <span class="text-[#1E56B8]">*</span></label>
                    <select name="gender" class="w-full rounded-lg border-blue-200 bg-white text-sm py-2.5 px-3.5 focus:border-[#1E56B8] focus:ring-2 focus:ring-[#1E56B8]/15" required>
                        <option value="">-- Pilih --</option>
                        <option value="Laki-laki" {{ old('gender', $data['gender'] ?? '') == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                        <option value="Perempuan" {{ old('gender', $data['gender'] ?? '') == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Agama <span class="text-[#1E56B8]">*</span></label>
                    <select name="religion" class="w-full rounded-lg border-blue-200 bg-white text-sm py-2.5 px-3.5 focus:border-[#1E56B8] focus:ring-2 focus:ring-[#1E56B8]/15" required>
                        <option value="">-- Pilih --</option>
                        @foreach(['Islam', 'Kristen', 'Katolik', 'Hindu', 'Buddha', 'Konghucu'] as $r)
                            <option value="{{ $r }}" {{ old('religion', $data['religion'] ?? '') == $r ? 'selected' : '' }}>{{ $r }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="md:col-span-2">
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Alamat Lengkap <span class="text-[#1E56B8]">*</span></label>
                    <textarea name="address" rows="3" placeholder="Alamat lengkap tinggal" class="w-full rounded-lg border-blue-200 bg-white text-sm py-2.5 px-3.5 focus:border-[#1E56B8] focus:ring-2 focus:ring-[#1E56B8]/15 resize-none" required>{{ old('address', $data['address'] ?? '') }}</textarea>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">No. WhatsApp / HP Aktif <span class="text-[#1E56B8]">*</span></label>
                    <input type="tel" 
                           name="phone" 
                           value="{{ old('phone', $data['phone'] ?? '') }}" 
                           placeholder="081234567890" 
                           class="w-full rounded-lg border-blue-200 bg-white text-sm py-2.5 px-3.5 font-mono focus:border-[#1E56B8] focus:ring-2 focus:ring-[#1E56B8]/15" 
                           required>
                    <p class="text-[11px] text-slate-500 mt-1">Pastikan nomor aktif untuk menerima info verifikasi berkas PPDB.</p>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Anak ke <span class="text-[#1E56B8]">*</span></label>
                    <input type="number" name="child_order" value="{{ old('child_order', $data['child_order'] ?? '') }}" min="1" placeholder="Urutan anak" class="w-full rounded-lg border-blue-200 bg-white text-sm py-2.5 px-3.5 focus:border-[#1E56B8] focus:ring-2 focus:ring-[#1E56B8]/15" required>
                </div>
            </div>
        @endif

        @if($step === 2)
            <div class="mb-6 pb-4 border-b border-blue-100">
                <h2 class="font-serif text-xl font-bold text-[#0B2A5B]">2. Data Orang Tua / Wali</h2>
                <p class="text-slate-500 text-xs mt-0.5">Lengkapi data ayah dan ibu kandung atau wali siswa.</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="md:col-span-2">
                    <h3 class="font-bold text-[#0B2A5B] text-sm bg-[#EEF4FF] px-4 py-2.5 rounded-lg border border-blue-100">Data Ayah</h3>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Nama Ayah <span class="text-[#1E56B8]">*</span></label>
                    <input type="text" name="father_name" value="{{ old('father_name', $data['father_name'] ?? '') }}" class="w-full rounded-lg border-blue-200 bg-white text-sm py-2.5 px-3.5 focus:border-[#1E56B8] focus:ring-2 focus:ring-[#1E56B8]/15" required>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Pekerjaan Ayah <span class="text-[#1E56B8]">*</span></label>
                    <input type="text" name="father_job" value="{{ old('father_job', $data['father_job'] ?? '') }}" class="w-full rounded-lg border-blue-200 bg-white text-sm py-2.5 px-3.5 focus:border-[#1E56B8] focus:ring-2 focus:ring-[#1E56B8]/15" required>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Pendidikan Ayah <span class="text-[#1E56B8]">*</span></label>
                    <select name="father_education" class="w-full rounded-lg border-blue-200 bg-white text-sm py-2.5 px-3.5 focus:border-[#1E56B8] focus:ring-2 focus:ring-[#1E56B8]/15" required>
                        <option value="">-- Pilih --</option>
                        @foreach(['SD', 'SMP', 'SMA', 'D3', 'S1', 'S2', 'S3'] as $e)
                            <option value="{{ $e }}" {{ old('father_education', $data['father_education'] ?? '') == $e ? 'selected' : '' }}>{{ $e == 'SMA' ? 'SMA/SMK' : $e }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="md:col-span-2 mt-2">
                    <h3 class="font-bold text-[#0B2A5B] text-sm bg-[#EEF4FF] px-4 py-2.5 rounded-lg border border-blue-100">Data Ibu</h3>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Nama Ibu <span class="text-[#1E56B8]">*</span></label>
                    <input type="text" name="mother_name" value="{{ old('mother_name', $data['mother_name'] ?? '') }}" class="w-full rounded-lg border-blue-200 bg-white text-sm py-2.5 px-3.5 focus:border-[#1E56B8] focus:ring-2 focus:ring-[#1E56B8]/15" required>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Pekerjaan Ibu <span class="text-[#1E56B8]">*</span></label>
                    <input type="text" name="mother_job" value="{{ old('mother_job', $data['mother_job'] ?? '') }}" class="w-full rounded-lg border-blue-200 bg-white text-sm py-2.5 px-3.5 focus:border-[#1E56B8] focus:ring-2 focus:ring-[#1E56B8]/15" required>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Pendidikan Ibu <span class="text-[#1E56B8]">*</span></label>
                    <select name="mother_education" class="w-full rounded-lg border-blue-200 bg-white text-sm py-2.5 px-3.5 focus:border-[#1E56B8] focus:ring-2 focus:ring-[#1E56B8]/15" required>
                        <option value="">-- Pilih --</option>
                        @foreach(['SD', 'SMP', 'SMA', 'D3', 'S1', 'S2', 'S3'] as $e)
                            <option value="{{ $e }}" {{ old('mother_education', $data['mother_education'] ?? '') == $e ? 'selected' : '' }}>{{ $e == 'SMA' ? 'SMA/SMK' : $e }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Penghasilan Orang Tua <span class="text-[#1E56B8]">*</span></label>
                    <select name="parent_income" class="w-full rounded-lg border-blue-200 bg-white text-sm py-2.5 px-3.5 focus:border-[#1E56B8] focus:ring-2 focus:ring-[#1E56B8]/15" required>
                        <option value="">-- Pilih --</option>
                        @foreach(['< 1 Juta' => '< Rp 1.000.000', '1-3 Juta' => 'Rp 1.000.000 - 3.000.000', '3-5 Juta' => 'Rp 3.000.000 - 5.000.000', '5-10 Juta' => 'Rp 5.000.000 - 10.000.000', '> 10 Juta' => '> Rp 10.000.000'] as $val => $label)
                            <option value="{{ $val }}" {{ old('parent_income', $data['parent_income'] ?? '') == $val ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        @endif

        @if($step === 3)
            <div class="mb-6 pb-4 border-b border-blue-100">
                <h2 class="font-serif text-xl font-bold text-[#0B2A5B]">3. Sekolah Asal (TK / PAUD)</h2>
                <p class="text-slate-500 text-xs mt-0.5">Isi jika calon siswa pernah menempuh pendidikan prasekolah.</p>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="md:col-span-2">
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Nama Sekolah Asal <span class="text-slate-400 font-normal">(Opsional)</span></label>
                    <input type="text" name="previous_school" value="{{ old('previous_school', $data['previous_school'] ?? '') }}" placeholder="Nama TK / PAUD / Sekolah Asal (jika ada)" class="w-full rounded-lg border-blue-200 bg-white text-sm py-2.5 px-3.5 focus:border-[#1E56B8] focus:ring-2 focus:ring-[#1E56B8]/15">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">NPSN Sekolah Asal <span class="text-slate-400 font-normal">(Opsional)</span></label>
                    <input type="text" name="previous_school_npsn" value="{{ old('previous_school_npsn', $data['previous_school_npsn'] ?? '') }}" placeholder="NPSN (jika ada)" class="w-full rounded-lg border-blue-200 bg-white text-sm py-2.5 px-3.5 focus:border-[#1E56B8] focus:ring-2 focus:ring-[#1E56B8]/15">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-700 mb-1.5">Tahun Lulus <span class="text-slate-400 font-normal">(Opsional)</span></label>
                    <input type="number" name="graduation_year" value="{{ old('graduation_year', $data['graduation_year'] ?? '') }}" min="2020" max="{{ date('Y') + 1 }}" placeholder="{{ date('Y') }}" class="w-full rounded-lg border-blue-200 bg-white text-sm py-2.5 px-3.5 focus:border-[#1E56B8] focus:ring-2 focus:ring-[#1E56B8]/15">
                </div>
            </div>
        @endif

        @if($step === 4)
            <div class="mb-6 pb-4 border-b border-blue-100">
                <h2 class="font-serif text-xl font-bold text-[#0B2A5B]">4. Unggah Dokumen Persyaratan</h2>
                <p class="text-slate-500 text-xs mt-0.5">Unggah scan atau foto berkas yang jelas dan terbaca.</p>
            </div>
            <div class="space-y-4">
                @foreach($documentTypes as $docType)
                    <div class="bg-[#EEF4FF]/65 rounded-xl p-4 border border-blue-100">
                        <label class="block text-sm font-semibold text-[#0B2A5B] mb-1">
                            {{ $docType->name }}
                            @if($docType->is_required) <span class="text-[#1E56B8]">*</span> @else <span class="text-slate-400 font-normal">(opsional)</span> @endif
                        </label>
                        @if($docType->allowed_formats)
                            <p class="text-xs text-slate-500 mb-3">Format: {{ $docType->allowed_formats }} | Maks: {{ $docType->max_size_kb }} KB</p>
                        @endif
                        <input type="file" name="documents[{{ $docType->id }}]" {{ $docType->is_required ? 'required' : '' }} class="w-full text-sm text-slate-600 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border file:border-blue-200 file:text-xs file:font-semibold file:bg-white file:text-[#0B2A5B] hover:file:bg-[#EEF4FF]">
                    </div>
                @endforeach
            </div>
        @endif

        @if($step === 5)
            <div class="mb-6 pb-4 border-b border-blue-100">
                <h2 class="font-serif text-xl font-bold text-[#0B2A5B]">5. Tinjau &amp; Kirim Pendaftaran</h2>
                <p class="text-slate-500 text-xs mt-0.5">Periksa kembali kebenaran seluruh data sebelum mengirim.</p>
            </div>

            <div class="space-y-4">
                <div class="bg-[#EEF4FF]/65 rounded-xl p-5 border border-blue-100">
                    <h3 class="font-bold text-[#0B2A5B] text-sm mb-3 pb-2 border-b border-blue-100">Data Siswa</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 text-sm">
                        <div><span class="text-slate-500">Nama:</span> <strong class="text-[#0B2A5B]">{{ $data['full_name'] ?? '-' }}</strong></div>
                        <div><span class="text-slate-500">NIK:</span> <strong class="text-[#0B2A5B]">{{ $data['nik'] ?? '-' }}</strong></div>
                        <div><span class="text-slate-500">NISN:</span> <strong class="text-[#0B2A5B]">{{ $data['nisn'] ?? '-' }}</strong></div>
                        <div><span class="text-slate-500">Lahir:</span> <strong class="text-[#0B2A5B]">{{ $data['birth_place'] ?? '-' }}, {{ $data['birth_date'] ?? '-' }}</strong></div>
                        <div><span class="text-slate-500">Gender:</span> <strong class="text-[#0B2A5B]">{{ $data['gender'] ?? '-' }}</strong></div>
                        <div><span class="text-slate-500">Agama:</span> <strong class="text-[#0B2A5B]">{{ $data['religion'] ?? '-' }}</strong></div>
                        <div class="sm:col-span-2"><span class="text-slate-500">Alamat:</span> <strong class="text-[#0B2A5B]">{{ $data['address'] ?? '-' }}</strong></div>
                        <div><span class="text-slate-500">Telepon:</span> <strong class="text-[#0B2A5B]">{{ $data['phone'] ?? '-' }}</strong></div>
                        <div><span class="text-slate-500">Anak ke:</span> <strong class="text-[#0B2A5B]">{{ $data['child_order'] ?? '-' }}</strong></div>
                    </div>
                </div>

                <div class="bg-[#EEF4FF]/65 rounded-xl p-5 border border-blue-100">
                    <h3 class="font-bold text-[#0B2A5B] text-sm mb-3 pb-2 border-b border-blue-100">Data Orang Tua</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 text-sm">
                        <div><span class="text-slate-500">Ayah:</span> <strong class="text-[#0B2A5B]">{{ $data['father_name'] ?? '-' }}</strong></div>
                        <div><span class="text-slate-500">Pekerjaan:</span> <strong class="text-[#0B2A5B]">{{ $data['father_job'] ?? '-' }}</strong></div>
                        <div><span class="text-slate-500">Pendidikan:</span> <strong class="text-[#0B2A5B]">{{ $data['father_education'] ?? '-' }}</strong></div>
                        <div><span class="text-slate-500">Ibu:</span> <strong class="text-[#0B2A5B]">{{ $data['mother_name'] ?? '-' }}</strong></div>
                        <div><span class="text-slate-500">Pekerjaan:</span> <strong class="text-[#0B2A5B]">{{ $data['mother_job'] ?? '-' }}</strong></div>
                        <div><span class="text-slate-500">Pendidikan:</span> <strong class="text-[#0B2A5B]">{{ $data['mother_education'] ?? '-' }}</strong></div>
                        <div class="sm:col-span-2"><span class="text-slate-500">Penghasilan:</span> <strong class="text-[#0B2A5B]">{{ $data['parent_income'] ?? '-' }}</strong></div>
                    </div>
                </div>

                <div class="bg-[#EEF4FF]/65 rounded-xl p-5 border border-blue-100">
                    <h3 class="font-bold text-[#0B2A5B] text-sm mb-3 pb-2 border-b border-blue-100">Sekolah Asal</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-2.5 text-sm">
                        <div class="sm:col-span-2"><span class="text-slate-500">Sekolah:</span> <strong class="text-[#0B2A5B]">{{ $data['previous_school'] ?? '-' }}</strong></div>
                        <div><span class="text-slate-500">NPSN:</span> <strong class="text-[#0B2A5B]">{{ $data['previous_school_npsn'] ?? '-' }}</strong></div>
                        <div><span class="text-slate-500">Tahun Lulus:</span> <strong class="text-[#0B2A5B]">{{ $data['graduation_year'] ?? '-' }}</strong></div>
                    </div>
                </div>
            </div>

            <div class="mt-6 bg-[#EEF4FF] rounded-xl p-5 border border-blue-100">
                <h4 class="text-sm font-bold text-[#0B2A5B]">Verifikasi Keamanan</h4>
                <p class="text-xs text-slate-600 mt-0.5">Jawab pertanyaan matematika sederhana berikut untuk menyelesaikan pendaftaran:</p>

                <div class="flex flex-col sm:flex-row sm:items-center gap-3 mt-3">
                    <div class="inline-flex items-center gap-2 bg-white px-4 py-2 rounded-lg border border-blue-200 text-[#0B2A5B] font-semibold text-sm">
                        <span>Hasil dari:</span>
                        <span class="font-mono text-[#1E56B8] font-bold text-base">{{ session('ppdb_captcha_q') ?? '7 + 4' }}</span>
                        <span>=</span>
                    </div>
                    <input type="number" 
                           name="security_captcha" 
                           placeholder="Hasil angka..." 
                           class="w-full sm:w-40 px-4 py-2 rounded-lg border border-blue-200 bg-white text-base font-bold text-center font-mono focus:border-[#1E56B8] focus:ring-2 focus:ring-[#1E56B8]/15" 
                           required>
                </div>
            </div>

            <div class="mt-4 bg-[#FFF9E6] rounded-xl p-4 border border-[#F3DF99]">
                <label class="flex items-start gap-3 cursor-pointer select-none">
                    <input type="checkbox" name="confirm_truth" value="1" class="mt-1 rounded border-[#FFC21A] text-[#0B2A5B] focus:ring-[#1E56B8]" required>
                    <span class="text-xs text-slate-700 leading-relaxed">
                        <strong class="text-[#0B2A5B] block mb-0.5">Pernyataan Keabsahan Data:</strong>
                        Saya menyatakan bahwa seluruh data calon siswa dan orang tua/wali yang dimasukkan adalah benar dan sah sesuai dokumen resmi (Akta Kelahiran &amp; Kartu Keluarga).
                    </span>
                </label>
            </div>
        @endif

        <div class="flex justify-between mt-8 pt-6 border-t border-blue-100">
            @if($step > 1)
                <a href="{{ route('public.ppdb.register.show') }}" class="bg-white hover:bg-[#EEF4FF] border border-[#1E56B8] text-[#1E56B8] px-5 py-2.5 rounded-lg font-semibold transition-colors text-sm flex items-center gap-2">
                    <i class="fas fa-arrow-left text-xs"></i> Sebelumnya
                </a>
            @else
                <div></div>
            @endif

            @if($step < 5)
                <button type="submit" class="bg-[#0B2A5B] hover:bg-[#082047] text-white px-6 py-2.5 rounded-lg font-semibold transition-colors text-sm flex items-center gap-2">
                    Selanjutnya <i class="fas fa-arrow-right text-xs text-[#FFC21A]"></i>
                </button>
            @else
                <button type="submit" name="action" value="submit" class="bg-[#FFC21A] hover:bg-[#f0b40e] text-[#0B2A5B] px-6 py-2.5 rounded-lg font-bold transition-colors text-sm flex items-center gap-2">
                    <i class="fas fa-paper-plane text-xs"></i> Kirim Pendaftaran
                </button>
            @endif
        </div>
    </form>

    <div class="mt-5 text-center">
        <form action="{{ route('public.ppdb.reset-form') }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin mengulang formulir pendaftaran dari awal?')">
            @csrf
            <button type="submit" class="text-xs text-slate-500 hover:text-[#0B2A5B] font-medium transition-colors inline-flex items-center gap-1.5">
                <i class="fas fa-rotate-left text-[10px]"></i>
                <span>Mulai Ulang / Reset Formulir</span>
            </button>
        </form>
    </div>
</div>
@endsection
