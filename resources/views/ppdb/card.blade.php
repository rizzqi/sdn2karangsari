<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kartu PPDB - {{ $registration->registration_number }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&family=Space+Grotesk:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Inter', sans-serif; }
        h1,h2,h3 { font-family: 'Space Grotesk', sans-serif; }
        @media print {
            body { margin: 0; padding: 16px; background: white; }
            .no-print { display: none !important; }
            .print-card { box-shadow: none !important; border: 2px solid #e5e7eb !important; }
        }
    </style>
</head>
<body class="bg-gradient-to-br from-slate-100 via-gray-50 to-slate-100 min-h-screen flex flex-col items-center justify-center p-4">
    <div class="no-print mb-8 text-center space-x-3">
        <button onclick="window.print()" class="bg-gradient-to-r from-sky-500 via-blue-600 to-indigo-600 text-white px-8 py-3.5 rounded-2xl font-bold hover:shadow-lg hover:shadow-blue-500/30 transition-all duration-300 text-sm hover:scale-105">
            <i class="fas fa-print mr-2"></i> Cetak Kartu
        </button>
        <button onclick="window.close()" class="bg-gray-200 text-gray-700 px-8 py-3.5 rounded-2xl font-bold hover:bg-gray-300 transition-all duration-300 text-sm">
            Tutup
        </button>
    </div>

    <div class="bg-white rounded-3xl shadow-2xl shadow-gray-200/50 w-full max-w-md print-card overflow-hidden" id="card">
        <div class="bg-gradient-to-br from-sky-500 via-blue-600 to-indigo-700 text-white text-center py-8 px-8 relative overflow-hidden">
            <div class="absolute top-0 right-0 w-40 h-40 bg-white/5 rounded-full -translate-y-1/2 translate-x-1/3"></div>
            <div class="absolute bottom-0 left-0 w-32 h-32 bg-white/5 rounded-full translate-y-1/2 -translate-x-1/4"></div>
            <div class="absolute inset-0" style="background-image:radial-gradient(circle, rgba(255,255,255,0.05) 1px, transparent 1px);background-size:24px 24px;"></div>
            <div class="relative z-10">
                <div class="h-16 w-16 bg-white/10 backdrop-blur-sm rounded-3xl flex items-center justify-center mx-auto mb-4 border border-white/20">
                    <i class="fas fa-graduation-cap text-2xl"></i>
                </div>
                <h1 class="text-lg font-extrabold tracking-wide uppercase">Kartu Pendaftaran PPDB</h1>
                <p class="text-blue-200/80 text-xs mt-1.5 font-semibold">SDN 2 Karangsari {{ date('Y') }}</p>
            </div>
        </div>

        <div class="p-8">
            <div class="text-center mb-6">
                <div class="h-28 w-28 bg-gradient-to-br from-gray-100 to-gray-50 rounded-3xl mx-auto flex items-center justify-center mb-2.5 border-2 border-dashed border-gray-200">
                    <i class="fas fa-user text-gray-300 text-4xl"></i>
                </div>
                <p class="text-[10px] text-gray-400 uppercase tracking-[0.15em] font-bold">Foto Siswa</p>
            </div>

            <div class="space-y-3.5 border-t border-gray-100 pt-6">
                <div class="flex justify-between items-center">
                    <span class="text-gray-400 text-xs font-medium">No. Registrasi</span>
                    <span class="font-extrabold text-sky-600 text-sm font-mono">{{ $registration->registration_number }}</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-gray-400 text-xs font-medium">Nama</span>
                    <span class="font-bold text-gray-900 text-sm">{{ $registration->full_name }}</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-gray-400 text-xs font-medium">Gelombang</span>
                    <span class="font-bold text-gray-900 text-sm">{{ $registration->wave->name ?? '-' }}</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-gray-400 text-xs font-medium">NISN</span>
                    <span class="font-bold text-gray-900 text-sm font-mono">{{ $registration->nisn ?: '-' }}</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-gray-400 text-xs font-medium">Tanggal Lahir</span>
                    <span class="font-bold text-gray-900 text-sm">{{ $registration->birth_date->format('d M Y') }}</span>
                </div>
                <div class="flex justify-between items-center">
                    <span class="text-gray-400 text-xs font-medium">Jenis Kelamin</span>
                    <span class="font-bold text-gray-900 text-sm">{{ $registration->gender }}</span>
                </div>
            </div>

            <div class="mt-7 text-center">
                <div class="inline-block bg-gray-50/80 p-5 rounded-2xl border border-gray-100/80">
                    <div class="h-32 w-32 bg-white flex items-center justify-center rounded-2xl border border-gray-200/80 shadow-sm">
                        <div class="text-center">
                            <i class="fas fa-qrcode text-gray-300 text-5xl block mb-1.5"></i>
                            <span class="text-[8px] text-gray-400 font-mono block leading-tight font-medium">{{ $registration->registration_number }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-6 text-center">
                <div class="border-t border-dashed border-gray-200 pt-5">
                    <p class="text-[10px] text-gray-400 font-medium">Dicetak pada: {{ now()->format('d M Y H:i') }}</p>
                    <p class="text-[10px] text-gray-400 mt-0.5 font-bold">SDN 2 Karangsari - {{ $registration->wave->name ?? 'PPDB' }}</p>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
