@extends('layouts.app')

@section('title', 'Daftar PPDB - SDN 2 Karangsari')

@section('content')
<div class="animated-bg text-white py-14 relative overflow-hidden">
    <div class="float-shape"></div>
    <div class="dots-pattern absolute inset-0"></div>
    <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        @include('partials.hero-breadcrumb', ['items' => [
            ['label' => 'PPDB Online', 'url' => route('public.ppdb.landing')],
            ['label' => 'Formulir Pendaftaran'],
        ]])
        <div>
            <div class="inline-flex items-center gap-2 bg-white/10 backdrop-blur-sm border border-white/20 px-4 py-2 rounded-full text-sm font-medium mb-4">
                <div class="h-2 w-2 bg-emerald-400 rounded-full animate-pulse"></div>
                Pendaftaran Online
            </div>
            <h1 class="text-3xl md:text-4xl font-extrabold">Pendaftaran PPDB</h1>
            <p class="text-blue-200/80 mt-1">Gelombang: <strong class="text-white">{{ $wave->name }}</strong></p>
        </div>
    </div>
</div>

<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="mb-10">
        @php
            $steps = ['Data Siswa', 'Data Orang Tua', 'Sekolah Asal', 'Upload Dokumen', 'Preview'];
        @endphp
        <div class="bg-white rounded-3xl border border-gray-100/80 shadow-sm p-5 md:p-6">
            <div class="flex items-center justify-between overflow-x-auto pb-2">
                @foreach($steps as $index => $label)
                    @php $num = $index + 1; @endphp
                    <div class="flex items-center {{ !$loop->last ? 'flex-1' : '' }}">
                        <div class="flex flex-col items-center flex-shrink-0">
                            <div class="h-11 w-11 rounded-2xl flex items-center justify-center font-extrabold text-sm transition-all duration-500
                                {{ $num < $step ? 'bg-gradient-to-br from-emerald-500 to-teal-600 text-white shadow-lg shadow-emerald-500/30' :
                                   ($num == $step ? 'bg-gradient-to-br from-sky-500 via-blue-600 to-indigo-600 text-white shadow-lg shadow-blue-500/30 animate-pulse' : 'bg-gray-100 text-gray-400') }}">
                                @if($num < $step)
                                    <i class="fas fa-check"></i>
                                @else
                                    {{ $num }}
                                @endif
                            </div>
                            <span class="text-[10px] mt-2 font-bold text-center whitespace-nowrap {{ $num <= $step ? 'text-sky-600' : 'text-gray-400' }} hidden sm:block">{{ $label }}</span>
                        </div>
                        @if(!$loop->last)
                            <div class="flex-1 h-1 mx-2 {{ $num < $step ? 'bg-gradient-to-r from-emerald-500 to-emerald-400' : 'bg-gray-200' }} rounded-full"></div>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    @if($errors->any())
        <div class="bg-red-50 border border-red-200/60 rounded-3xl p-6 mb-6">
            <div class="flex items-center gap-3 mb-3">
                <div class="h-9 w-9 bg-red-100 rounded-xl flex items-center justify-center">
                    <i class="fas fa-exclamation-triangle text-red-500 text-sm"></i>
                </div>
                <p class="font-bold text-red-700 text-sm">Mohon periksa kembali form Anda</p>
            </div>
            <ul class="list-disc list-inside text-red-600 text-sm ml-12 space-y-1">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('public.ppdb.register.process') }}" method="POST" enctype="multipart/form-data" class="bg-white rounded-3xl border border-gray-100/80 p-8 md:p-10 shadow-sm">
        @csrf
        <input type="hidden" name="step" value="{{ $step }}">
        <!-- Anti-Spam Honeypot -->
        <input type="text" name="system_security_check" style="display:none!important; position:absolute; left:-9999px;" tabindex="-1" autocomplete="off">
        @php $data = (array) $data; @endphp

        @if($step === 1)
            <div class="flex items-center gap-3 mb-7">
                <div class="h-11 w-11 bg-gradient-to-br from-sky-400 to-blue-600 rounded-2xl flex items-center justify-center shadow-lg shadow-sky-500/20">
                    <i class="fas fa-user text-white"></i>
                </div>
                <div>
                    <h2 class="text-xl font-extrabold text-gray-900">Data Siswa</h2>
                    <p class="text-gray-400 text-xs font-medium">Lengkapi data diri calon siswa</p>
                </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div class="md:col-span-2">
                    <label class="block text-sm font-bold text-gray-700 mb-2">Nama Lengkap <span class="text-red-500">*</span></label>
                    <input type="text" name="full_name" value="{{ old('full_name', $data['full_name'] ?? '') }}" placeholder="Nama lengkap sesuai akta" class="w-full rounded-2xl border-gray-200/80 bg-gray-50/50 shadow-sm focus:border-sky-500 focus:ring-4 focus:ring-sky-500/10 transition-all duration-300 text-sm py-3.5 px-4" required>
                </div>
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">NIK <span class="text-red-500">*</span></label>
                    <input type="text" name="nik" value="{{ old('nik', $data['nik'] ?? '') }}" maxlength="16" placeholder="16 digit NIK" class="w-full rounded-2xl border-gray-200/80 bg-gray-50/50 shadow-sm focus:border-sky-500 focus:ring-4 focus:ring-sky-500/10 transition-all duration-300 text-sm py-3.5 px-4" required>
                </div>
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">NISN <span class="text-xs text-gray-400 font-normal">(Opsional)</span></label>
                    <input type="text" name="nisn" value="{{ old('nisn', $data['nisn'] ?? '') }}" placeholder="NISN (jika ada)" class="w-full rounded-2xl border-gray-200/80 bg-gray-50/50 shadow-sm focus:border-sky-500 focus:ring-4 focus:ring-sky-500/10 transition-all duration-300 text-sm py-3.5 px-4">
                </div>
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Tempat Lahir <span class="text-red-500">*</span></label>
                    <input type="text" name="birth_place" value="{{ old('birth_place', $data['birth_place'] ?? '') }}" placeholder="Kota kelahiran" class="w-full rounded-2xl border-gray-200/80 bg-gray-50/50 shadow-sm focus:border-sky-500 focus:ring-4 focus:ring-sky-500/10 transition-all duration-300 text-sm py-3.5 px-4" required>
                </div>
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Tanggal Lahir <span class="text-red-500">*</span></label>
                    <input type="date" name="birth_date" value="{{ old('birth_date', $data['birth_date'] ?? '') }}" class="w-full rounded-2xl border-gray-200/80 bg-gray-50/50 shadow-sm focus:border-sky-500 focus:ring-4 focus:ring-sky-500/10 transition-all duration-300 text-sm py-3.5 px-4" required>
                </div>
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Jenis Kelamin <span class="text-red-500">*</span></label>
                    <select name="gender" class="w-full rounded-2xl border-gray-200/80 bg-gray-50/50 shadow-sm focus:border-sky-500 focus:ring-4 focus:ring-sky-500/10 transition-all duration-300 text-sm py-3.5 px-4" required>
                        <option value="">-- Pilih --</option>
                        <option value="Laki-laki" {{ old('gender', $data['gender'] ?? '') == 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                        <option value="Perempuan" {{ old('gender', $data['gender'] ?? '') == 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Agama <span class="text-red-500">*</span></label>
                    <select name="religion" class="w-full rounded-2xl border-gray-200/80 bg-gray-50/50 shadow-sm focus:border-sky-500 focus:ring-4 focus:ring-sky-500/10 transition-all duration-300 text-sm py-3.5 px-4" required>
                        <option value="">-- Pilih --</option>
                        @foreach(['Islam', 'Kristen', 'Katolik', 'Hindu', 'Buddha', 'Konghucu'] as $r)
                            <option value="{{ $r }}" {{ old('religion', $data['religion'] ?? '') == $r ? 'selected' : '' }}>{{ $r }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="md:col-span-2">
                    <label class="block text-sm font-bold text-gray-700 mb-2">Alamat Lengkap <span class="text-red-500">*</span></label>
                    <textarea name="address" rows="3" placeholder="Alamat lengkap tinggal" class="w-full rounded-2xl border-gray-200/80 bg-gray-50/50 shadow-sm focus:border-sky-500 focus:ring-4 focus:ring-sky-500/10 transition-all duration-300 text-sm py-3.5 px-4 resize-none" required>{{ old('address', $data['address'] ?? '') }}</textarea>
                </div>
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">
                        No. WhatsApp / HP Aktif <span class="text-red-500">*</span>
                    </label>
                    <div class="relative">
                        <div class="absolute left-4 top-1/2 -translate-y-1/2 text-slate-400 font-bold text-sm pointer-events-none select-none">
                            <i class="fab fa-whatsapp text-emerald-500 mr-1 text-base"></i>
                        </div>
                        <input type="tel" 
                               name="phone" 
                               value="{{ old('phone', $data['phone'] ?? '') }}" 
                               placeholder="081234567890" 
                               class="w-full rounded-2xl border-gray-200/80 bg-gray-50/50 shadow-sm focus:border-sky-500 focus:bg-white focus:ring-4 focus:ring-sky-500/10 transition-all duration-300 text-sm py-3.5 pl-11 pr-4 font-mono font-medium" 
                               required>
                    </div>
                    <p class="text-[11px] text-gray-400 mt-1">Pastikan nomor aktif untuk menerima pengumuman & verifikasi berkas PPDB.</p>
                </div>
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Anak ke <span class="text-red-500">*</span></label>
                    <input type="number" name="child_order" value="{{ old('child_order', $data['child_order'] ?? '') }}" min="1" placeholder="Urutan anak" class="w-full rounded-2xl border-gray-200/80 bg-gray-50/50 shadow-sm focus:border-sky-500 focus:ring-4 focus:ring-sky-500/10 transition-all duration-300 text-sm py-3.5 px-4" required>
                </div>
            </div>
        @endif

        @if($step === 2)
            <div class="flex items-center gap-3 mb-7">
                <div class="h-11 w-11 bg-gradient-to-br from-sky-400 to-blue-600 rounded-2xl flex items-center justify-center shadow-lg shadow-sky-500/20">
                    <i class="fas fa-users text-white"></i>
                </div>
                <div>
                    <h2 class="text-xl font-extrabold text-gray-900">Data Orang Tua</h2>
                    <p class="text-gray-400 text-xs font-medium">Lengkapi data orang tua / wali</p>
                </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div class="md:col-span-2">
                    <div class="bg-gradient-to-r from-blue-50 to-indigo-50 rounded-2xl p-5 border border-blue-100/50">
                        <h3 class="font-bold text-blue-800 text-sm flex items-center gap-2.5"><div class="h-7 w-7 bg-blue-500 rounded-lg flex items-center justify-center"><i class="fas fa-male text-white text-xs"></i></div> Data Ayah</h3>
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Nama Ayah <span class="text-red-500">*</span></label>
                    <input type="text" name="father_name" value="{{ old('father_name', $data['father_name'] ?? '') }}" class="w-full rounded-2xl border-gray-200/80 bg-gray-50/50 shadow-sm focus:border-sky-500 focus:ring-4 focus:ring-sky-500/10 transition-all duration-300 text-sm py-3.5 px-4" required>
                </div>
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Pekerjaan Ayah <span class="text-red-500">*</span></label>
                    <input type="text" name="father_job" value="{{ old('father_job', $data['father_job'] ?? '') }}" class="w-full rounded-2xl border-gray-200/80 bg-gray-50/50 shadow-sm focus:border-sky-500 focus:ring-4 focus:ring-sky-500/10 transition-all duration-300 text-sm py-3.5 px-4" required>
                </div>
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Pendidikan Ayah <span class="text-red-500">*</span></label>
                    <select name="father_education" class="w-full rounded-2xl border-gray-200/80 bg-gray-50/50 shadow-sm focus:border-sky-500 focus:ring-4 focus:ring-sky-500/10 transition-all duration-300 text-sm py-3.5 px-4" required>
                        <option value="">-- Pilih --</option>
                        @foreach(['SD', 'SMP', 'SMA', 'D3', 'S1', 'S2', 'S3'] as $e)
                            <option value="{{ $e }}" {{ old('father_education', $data['father_education'] ?? '') == $e ? 'selected' : '' }}>{{ $e == 'SMA' ? 'SMA/SMK' : $e }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="md:col-span-2 mt-3">
                    <div class="bg-gradient-to-r from-pink-50 to-rose-50 rounded-2xl p-5 border border-pink-100/50">
                        <h3 class="font-bold text-pink-800 text-sm flex items-center gap-2.5"><div class="h-7 w-7 bg-pink-500 rounded-lg flex items-center justify-center"><i class="fas fa-female text-white text-xs"></i></div> Data Ibu</h3>
                    </div>
                </div>
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Nama Ibu <span class="text-red-500">*</span></label>
                    <input type="text" name="mother_name" value="{{ old('mother_name', $data['mother_name'] ?? '') }}" class="w-full rounded-2xl border-gray-200/80 bg-gray-50/50 shadow-sm focus:border-sky-500 focus:ring-4 focus:ring-sky-500/10 transition-all duration-300 text-sm py-3.5 px-4" required>
                </div>
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Pekerjaan Ibu <span class="text-red-500">*</span></label>
                    <input type="text" name="mother_job" value="{{ old('mother_job', $data['mother_job'] ?? '') }}" class="w-full rounded-2xl border-gray-200/80 bg-gray-50/50 shadow-sm focus:border-sky-500 focus:ring-4 focus:ring-sky-500/10 transition-all duration-300 text-sm py-3.5 px-4" required>
                </div>
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Pendidikan Ibu <span class="text-red-500">*</span></label>
                    <select name="mother_education" class="w-full rounded-2xl border-gray-200/80 bg-gray-50/50 shadow-sm focus:border-sky-500 focus:ring-4 focus:ring-sky-500/10 transition-all duration-300 text-sm py-3.5 px-4" required>
                        <option value="">-- Pilih --</option>
                        @foreach(['SD', 'SMP', 'SMA', 'D3', 'S1', 'S2', 'S3'] as $e)
                            <option value="{{ $e }}" {{ old('mother_education', $data['mother_education'] ?? '') == $e ? 'selected' : '' }}>{{ $e == 'SMA' ? 'SMA/SMK' : $e }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Penghasilan Orang Tua <span class="text-red-500">*</span></label>
                    <select name="parent_income" class="w-full rounded-2xl border-gray-200/80 bg-gray-50/50 shadow-sm focus:border-sky-500 focus:ring-4 focus:ring-sky-500/10 transition-all duration-300 text-sm py-3.5 px-4" required>
                        <option value="">-- Pilih --</option>
                        @foreach(['< 1 Juta' => '< Rp 1.000.000', '1-3 Juta' => 'Rp 1.000.000 - 3.000.000', '3-5 Juta' => 'Rp 3.000.000 - 5.000.000', '5-10 Juta' => 'Rp 5.000.000 - 10.000.000', '> 10 Juta' => '> Rp 10.000.000'] as $val => $label)
                            <option value="{{ $val }}" {{ old('parent_income', $data['parent_income'] ?? '') == $val ? 'selected' : '' }}>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        @endif

        @if($step === 3)
            <div class="flex items-center gap-3 mb-7">
                <div class="h-11 w-11 bg-gradient-to-br from-sky-400 to-blue-600 rounded-2xl flex items-center justify-center shadow-lg shadow-sky-500/20">
                    <i class="fas fa-school text-white"></i>
                </div>
                <div>
                    <h2 class="text-xl font-extrabold text-gray-900">Sekolah Asal</h2>
                    <p class="text-gray-400 text-xs font-medium">Data sekolah asal siswa</p>
                </div>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div class="md:col-span-2">
                    <label class="block text-sm font-bold text-gray-700 mb-2">Nama Sekolah Asal <span class="text-xs text-gray-400 font-normal">(Opsional)</span></label>
                    <input type="text" name="previous_school" value="{{ old('previous_school', $data['previous_school'] ?? '') }}" placeholder="Nama TK / PAUD / Sekolah Asal (jika ada)" class="w-full rounded-2xl border-gray-200/80 bg-gray-50/50 shadow-sm focus:border-sky-500 focus:ring-4 focus:ring-sky-500/10 transition-all duration-300 text-sm py-3.5 px-4">
                </div>
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">NPSN Sekolah Asal <span class="text-xs text-gray-400 font-normal">(Opsional)</span></label>
                    <input type="text" name="previous_school_npsn" value="{{ old('previous_school_npsn', $data['previous_school_npsn'] ?? '') }}" placeholder="NPSN (jika ada)" class="w-full rounded-2xl border-gray-200/80 bg-gray-50/50 shadow-sm focus:border-sky-500 focus:ring-4 focus:ring-sky-500/10 transition-all duration-300 text-sm py-3.5 px-4">
                </div>
                <div>
                    <label class="block text-sm font-bold text-gray-700 mb-2">Tahun Lulus <span class="text-xs text-gray-400 font-normal">(Opsional)</span></label>
                    <input type="number" name="graduation_year" value="{{ old('graduation_year', $data['graduation_year'] ?? '') }}" min="2020" max="{{ date('Y') + 1 }}" placeholder="{{ date('Y') }}" class="w-full rounded-2xl border-gray-200/80 bg-gray-50/50 shadow-sm focus:border-sky-500 focus:ring-4 focus:ring-sky-500/10 transition-all duration-300 text-sm py-3.5 px-4">
                </div>
            </div>
        @endif

        @if($step === 4)
            <div class="flex items-center gap-3 mb-7">
                <div class="h-11 w-11 bg-gradient-to-br from-sky-400 to-blue-600 rounded-2xl flex items-center justify-center shadow-lg shadow-sky-500/20">
                    <i class="fas fa-file-upload text-white"></i>
                </div>
                <div>
                    <h2 class="text-xl font-extrabold text-gray-900">Upload Dokumen</h2>
                    <p class="text-gray-400 text-xs font-medium">Unggah berkas yang diperlukan</p>
                </div>
            </div>
            <div class="space-y-4">
                @foreach($documentTypes as $docType)
                    <div class="bg-gray-50/80 rounded-2xl p-5 border border-gray-100/80 hover:border-sky-200 transition-all duration-300">
                        <label class="block text-sm font-bold text-gray-700 mb-2">
                            {{ $docType->name }}
                            @if($docType->is_required) <span class="text-red-500">*</span> @else <span class="text-gray-400 font-normal">(opsional)</span> @endif
                        </label>
                        @if($docType->allowed_formats)
                            <p class="text-xs text-gray-400 mb-3 font-medium">Format: {{ $docType->allowed_formats }} | Maks: {{ $docType->max_size_kb }} KB</p>
                        @endif
                        <input type="file" name="documents[{{ $docType->id }}]" {{ $docType->is_required ? 'required' : '' }} class="w-full text-sm text-gray-500 file:mr-4 file:py-2.5 file:px-5 file:rounded-xl file:border-0 file:text-sm file:font-bold file:bg-sky-50 file:text-sky-700 hover:file:bg-sky-100 file:transition">
                    </div>
                @endforeach
            </div>
        @endif

        @if($step === 5)
            <div class="flex items-center gap-3 mb-7">
                <div class="h-11 w-11 bg-gradient-to-br from-sky-400 to-blue-600 rounded-2xl flex items-center justify-center shadow-lg shadow-sky-500/20">
                    <i class="fas fa-eye text-white"></i>
                </div>
                <div>
                    <h2 class="text-xl font-extrabold text-gray-900">Preview & Submit</h2>
                    <p class="text-gray-400 text-xs font-medium">Pastikan semua data sudah benar</p>
                </div>
            </div>

            <div class="space-y-4">
                <div class="bg-gradient-to-br from-sky-50/80 to-blue-50/80 rounded-2xl p-6 border border-sky-100/50">
                    <h3 class="font-bold text-gray-900 mb-4 flex items-center gap-2.5">
                        <div class="h-8 w-8 bg-gradient-to-br from-sky-400 to-blue-600 rounded-xl flex items-center justify-center shadow-sm"><i class="fas fa-user text-white text-xs"></i></div>
                        Data Siswa
                    </h3>
                    <div class="grid grid-cols-2 gap-3 text-sm">
                        <div><span class="text-gray-400 font-medium">Nama:</span> <strong class="text-gray-900">{{ $data['full_name'] ?? '-' }}</strong></div>
                        <div><span class="text-gray-400 font-medium">NIK:</span> <strong class="text-gray-900">{{ $data['nik'] ?? '-' }}</strong></div>
                        <div><span class="text-gray-400 font-medium">NISN:</span> <strong class="text-gray-900">{{ $data['nisn'] ?? '-' }}</strong></div>
                        <div><span class="text-gray-400 font-medium">Lahir:</span> <strong class="text-gray-900">{{ $data['birth_place'] ?? '-' }}, {{ $data['birth_date'] ?? '-' }}</strong></div>
                        <div><span class="text-gray-400 font-medium">Gender:</span> <strong class="text-gray-900">{{ $data['gender'] ?? '-' }}</strong></div>
                        <div><span class="text-gray-400 font-medium">Agama:</span> <strong class="text-gray-900">{{ $data['religion'] ?? '-' }}</strong></div>
                        <div class="col-span-2"><span class="text-gray-400 font-medium">Alamat:</span> <strong class="text-gray-900">{{ $data['address'] ?? '-' }}</strong></div>
                        <div><span class="text-gray-400 font-medium">Telepon:</span> <strong class="text-gray-900">{{ $data['phone'] ?? '-' }}</strong></div>
                        <div><span class="text-gray-400 font-medium">Anak ke:</span> <strong class="text-gray-900">{{ $data['child_order'] ?? '-' }}</strong></div>
                    </div>
                </div>

                <div class="bg-gradient-to-br from-pink-50/80 to-rose-50/80 rounded-2xl p-6 border border-pink-100/50">
                    <h3 class="font-bold text-gray-900 mb-4 flex items-center gap-2.5">
                        <div class="h-8 w-8 bg-gradient-to-br from-pink-400 to-rose-600 rounded-xl flex items-center justify-center shadow-sm"><i class="fas fa-users text-white text-xs"></i></div>
                        Data Orang Tua
                    </h3>
                    <div class="grid grid-cols-2 gap-3 text-sm">
                        <div><span class="text-gray-400 font-medium">Ayah:</span> <strong class="text-gray-900">{{ $data['father_name'] ?? '-' }}</strong></div>
                        <div><span class="text-gray-400 font-medium">Pekerjaan:</span> <strong class="text-gray-900">{{ $data['father_job'] ?? '-' }}</strong></div>
                        <div><span class="text-gray-400 font-medium">Pendidikan:</span> <strong class="text-gray-900">{{ $data['father_education'] ?? '-' }}</strong></div>
                        <div><span class="text-gray-400 font-medium">Ibu:</span> <strong class="text-gray-900">{{ $data['mother_name'] ?? '-' }}</strong></div>
                        <div><span class="text-gray-400 font-medium">Pekerjaan:</span> <strong class="text-gray-900">{{ $data['mother_job'] ?? '-' }}</strong></div>
                        <div><span class="text-gray-400 font-medium">Pendidikan:</span> <strong class="text-gray-900">{{ $data['mother_education'] ?? '-' }}</strong></div>
                        <div class="col-span-2"><span class="text-gray-400 font-medium">Penghasilan:</span> <strong class="text-gray-900">{{ $data['parent_income'] ?? '-' }}</strong></div>
                    </div>
                </div>

                <div class="bg-gradient-to-br from-emerald-50/80 to-teal-50/80 rounded-2xl p-6 border border-emerald-100/50">
                    <h3 class="font-bold text-gray-900 mb-4 flex items-center gap-2.5">
                        <div class="h-8 w-8 bg-gradient-to-br from-emerald-400 to-teal-600 rounded-xl flex items-center justify-center shadow-sm"><i class="fas fa-school text-white text-xs"></i></div>
                        Sekolah Asal
                    </h3>
                    <div class="grid grid-cols-2 gap-3 text-sm">
                        <div class="col-span-2"><span class="text-gray-400 font-medium">Sekolah:</span> <strong class="text-gray-900">{{ $data['previous_school'] ?? '-' }}</strong></div>
                        <div><span class="text-gray-400 font-medium">NPSN:</span> <strong class="text-gray-900">{{ $data['previous_school_npsn'] ?? '-' }}</strong></div>
                        <div><span class="text-gray-400 font-medium">Tahun Lulus:</span> <strong class="text-gray-900">{{ $data['graduation_year'] ?? '-' }}</strong></div>
                    </div>
                </div>
            </div>

            <!-- Anti-Spam Security Question -->
            <div class="mt-7 bg-gradient-to-r from-sky-50 via-blue-50 to-indigo-50 rounded-3xl p-6 border border-sky-200/80 shadow-sm">
                <div class="flex items-center gap-3 mb-2">
                    <div class="h-9 w-9 bg-sky-500 text-white rounded-xl flex items-center justify-center text-sm shadow-md shadow-sky-500/20 flex-shrink-0">
                        <i class="fas fa-shield-halved"></i>
                    </div>
                    <div>
                        <h4 class="text-sm font-black text-slate-900">Verifikasi Keamanan Anti-Spam / Anti-Bot</h4>
                        <p class="text-xs text-slate-500">Jawab pertanyaan matematika sederhana berikut untuk menyelesaikan pendaftaran:</p>
                    </div>
                </div>

                <div class="flex flex-col sm:flex-row sm:items-center gap-3 mt-4">
                    <div class="inline-flex items-center gap-2 bg-white px-4 py-2.5 rounded-2xl border border-sky-200 text-slate-800 font-bold text-sm shadow-sm">
                        <span>Berapa hasil dari:</span>
                        <span class="font-mono text-sky-700 font-black text-lg bg-sky-100/70 px-3 py-1 rounded-xl">{{ session('ppdb_captcha_q') ?? '7 + 4' }}</span>
                        <span>=</span>
                    </div>
                    <input type="number" 
                           name="security_captcha" 
                           placeholder="Hasil angka..." 
                           class="w-full sm:w-44 px-4 py-2.5 rounded-2xl border border-sky-300 bg-white text-base font-black text-center font-mono focus:border-sky-500 focus:ring-4 focus:ring-sky-500/20 transition-all shadow-sm" 
                           required>
                </div>
            </div>

            <!-- Pernyataan Tanggung Jawab Hukum & Anti-Data Palsu -->
            <div class="mt-4 bg-amber-50/90 rounded-2xl p-5 border border-amber-200/70">
                <label class="flex items-start gap-3.5 cursor-pointer select-none">
                    <input type="checkbox" name="confirm_truth" value="1" class="mt-1 rounded-lg border-amber-300 text-sky-600 focus:ring-sky-500" required>
                    <span class="text-xs text-slate-700 leading-relaxed font-medium">
                        <strong class="text-amber-900 block font-bold mb-0.5"><i class="fas fa-file-contract text-amber-600 mr-1"></i> Pernyataan Keabsahan Data (Pakta Integritas):</strong>
                        Saya menyatakan secara sadar bahwa seluruh data calon siswa dan data orang tua/wali yang dimasukkan adalah asli, benar, dan sah sesuai dokumen negara (Akta Lahir & Kartu Keluarga). Saya bersedia dikenakan diskualifikasi dan pembatalan status penerimaan jika data terbukti fiktif atau palsu.
                    </span>
                </label>
            </div>
        @endif

        <div class="flex justify-between mt-10 pt-7 border-t border-gray-100">
            @if($step > 1)
                <a href="{{ route('public.ppdb.register.show') }}" class="bg-gray-100 text-gray-600 px-7 py-3.5 rounded-2xl font-bold hover:bg-gray-200 transition-all duration-300 text-sm flex items-center gap-2 hover:-translate-y-0.5">
                    <i class="fas fa-arrow-left"></i> Sebelumnya
                </a>
            @else
                <div></div>
            @endif

            @if($step < 5)
                <button type="submit" class="btn-shine bg-gradient-to-r from-sky-500 via-blue-600 to-indigo-600 text-white px-8 py-3.5 rounded-2xl font-bold hover:shadow-lg hover:shadow-blue-500/30 transition-all duration-300 text-sm hover:scale-105 flex items-center gap-2">
                    Selanjutnya <i class="fas fa-arrow-right"></i>
                </button>
            @else
                <button type="submit" name="action" value="submit" class="btn-shine bg-gradient-to-r from-blue-600 via-blue-700 to-indigo-700 text-white px-8 py-3.5 rounded-2xl font-bold hover:shadow-lg hover:shadow-blue-500/30 transition-all duration-300 text-sm hover:scale-105 flex items-center gap-2">
                    <i class="fas fa-paper-plane"></i> Kirim Pendaftaran
                </button>
            @endif
        </div>
    </form>

    <!-- Tombol Reset Formulir -->
    <div class="mt-6 text-center">
        <form action="{{ route('public.ppdb.reset-form') }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin mengulang formulir pendaftaran dari awal?')">
            @csrf
            <button type="submit" class="text-xs text-slate-400 hover:text-rose-600 font-semibold transition inline-flex items-center gap-1.5">
                <i class="fas fa-rotate-left text-[10px]"></i>
                <span>Mulai Ulang / Reset Formulir Pendaftaran</span>
            </button>
        </form>
    </div>
</div>
@endsection
