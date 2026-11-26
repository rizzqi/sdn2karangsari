@extends('layouts.admin')
@section('content')
<div class="max-w-3xl mx-auto space-y-6">
    <div class="flex items-center justify-between">
        <div>
            <h3 class="text-xl font-bold text-gray-800">Import Data Siswa</h3>
            <p class="text-sm text-gray-500">Unggah file Excel Dapodik / data siswa untuk dimasukkan langsung ke sistem</p>
        </div>
        <a href="{{ route('admin.students.index') }}" class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-4 py-2 rounded-lg text-sm font-semibold flex items-center gap-2">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>

    @if(session('import_errors'))
        <div class="bg-amber-50 border border-amber-200 rounded-xl p-5">
            <div class="flex items-center gap-3 mb-3">
                <i class="fas fa-exclamation-triangle text-amber-600 text-lg"></i>
                <h4 class="font-bold text-amber-800 text-sm">Daftar Baris yang Dilewati / Mengalami Kesalahan:</h4>
            </div>
            <div class="max-h-60 overflow-y-auto space-y-2 text-xs">
                @foreach(session('import_errors') as $err)
                    <div class="bg-white/80 p-2.5 rounded-lg border border-amber-200/60">
                        <span class="font-bold text-gray-800">Baris {{ $err['row'] }} ({{ $err['name'] }}):</span>
                        <ul class="list-disc list-inside text-red-600 mt-1">
                            @foreach($err['errors'] as $msg)
                                <li>{{ $msg }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

    <!-- Upload Box -->
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 md:p-8">
        <form method="POST" action="{{ route('admin.students.import') }}" enctype="multipart/form-data" class="space-y-6">
            @csrf

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-2">Pilih File Excel (.xlsx / .xls / .csv) <span class="text-red-500">*</span></label>
                <div class="border-2 border-dashed border-gray-300 rounded-2xl p-6 text-center hover:border-blue-500 transition bg-gray-50/50">
                    <input type="file" name="file" accept=".xlsx,.xls,.csv" class="w-full text-sm text-gray-500 file:mr-4 file:py-2.5 file:px-5 file:rounded-xl file:border-0 file:text-sm file:font-bold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100 file:transition cursor-pointer" required>
                    <p class="text-xs text-gray-400 mt-2">Mendukung format file Daftar Peserta Didik / Dapodik</p>
                </div>
                @error('file') <span class="text-red-500 text-sm mt-1 block">{{ $message }}</span> @enderror
            </div>

            <div>
                <label class="block text-sm font-semibold text-gray-700 mb-1">Rombel / Kelas Tujuan</label>
                <select name="default_class_id" class="border border-gray-300 rounded-xl px-4 py-2.5 w-full focus:outline-none focus:ring-2 focus:ring-blue-500 text-sm">
                    <option value="">-- Otomatis Sesuai Kolom "Rombel Saat Ini" di Excel --</option>
                    @foreach($classes as $cls)
                        <option value="{{ $cls->id }}">{{ $cls->name }}</option>
                    @endforeach
                </select>
                <p class="text-xs text-emerald-600 font-medium mt-1.5">
                    <i class="fas fa-check-circle"></i> Sistem otomatis mendeteksi kolom <strong>"Rombel Saat Ini"</strong> (Kelas 1 - Kelas 6) dari file Dapodik Anda. Biarkan opsi di atas tetap <em>Otomatis</em>.
                </p>
            </div>

            <div class="bg-blue-50/70 rounded-xl p-4 border border-blue-100 text-xs text-gray-600 space-y-1.5">
                <p class="font-bold text-blue-900"><i class="fas fa-check-circle text-blue-600 mr-1"></i> Informasi Otomatis:</p>
                <p>• Kolom <strong>NIPD</strong> akan otomatis dijadikan sebagai <strong>NIS</strong> siswa.</p>
                <p>• Kolom <strong>Nama, JK, NISN, dan Tanggal Lahir</strong> otomatis dibaca dari file Excel.</p>
                <p>• Jika ada data siswa yang sudah terdaftar sebelumnya (NIPD duplikat), sistem akan otomatis melewatinya tanpa menghentikan proses siswa lainnya.</p>
            </div>

            <div class="flex items-center justify-end gap-3 pt-4 border-t border-gray-100">
                <a href="{{ route('admin.students.index') }}" class="bg-gray-100 hover:bg-gray-200 text-gray-700 px-5 py-2.5 rounded-xl font-semibold text-sm">Batal</a>
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-2.5 rounded-xl font-bold text-sm flex items-center gap-2 shadow-sm transition">
                    <i class="fas fa-upload"></i> Mulai Import Data
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
