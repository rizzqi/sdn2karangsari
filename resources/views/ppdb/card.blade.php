<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kartu PPDB - {{ $registration->registration_number }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&family=Source+Serif+4:wght@600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .font-serif { font-family: 'Source Serif 4', Georgia, serif; }
        @media print {
            body { margin: 0; padding: 16px; background: white; }
            .no-print { display: none !important; }
            .print-card { box-shadow: none !important; border: 1px solid #0B2A5B !important; }
        }
    </style>
</head>
<body class="bg-[#EEF4FF] min-h-screen flex flex-col items-center justify-center p-4">
    <div class="no-print mb-6 text-center space-x-2">
        <button onclick="window.print()" class="bg-[#0B2A5B] hover:bg-[#082047] text-white px-6 py-2.5 rounded-lg font-semibold text-sm transition-colors">
            <i class="fas fa-print mr-1.5 text-[#FFC21A]"></i> Cetak Kartu
        </button>
        <button onclick="window.close()" class="bg-white hover:bg-blue-50 text-[#1E56B8] border border-[#1E56B8] px-6 py-2.5 rounded-lg font-semibold text-sm transition-colors">
            Tutup
        </button>
    </div>

    <div class="bg-white rounded-xl border border-blue-200 shadow-[0_18px_40px_-14px_rgba(11,42,91,0.16)] w-full max-w-md print-card overflow-hidden" id="card">
        <div class="bg-[#0B2A5B] text-white text-center py-6 px-6 border-b-4 border-[#FFC21A]">
            <h1 class="font-serif text-lg font-bold tracking-wide uppercase">Kartu Bukti Pendaftaran PPDB</h1>
            <p class="text-blue-200 text-xs mt-1">SDN 2 Karangsari • Tahun Ajaran {{ date('Y') }}/{{ date('Y') + 1 }}</p>
        </div>

        <div class="p-6 sm:p-7">
            <div class="text-center mb-5">
                <div class="h-28 w-24 bg-[#EEF4FF] rounded-lg mx-auto flex items-center justify-center mb-2 border border-dashed border-blue-200">
                    <span class="text-[11px] text-[#1E56B8] font-medium">Pas Foto<br>3x4</span>
                </div>
            </div>

            <div class="space-y-3 border-t border-blue-100 pt-5 text-sm">
                <div class="flex justify-between items-center gap-2">
                    <span class="text-slate-500 text-xs">No. Registrasi</span>
                    <span class="font-bold text-[#1E56B8] font-mono">{{ $registration->registration_number }}</span>
                </div>
                <div class="flex justify-between items-center gap-2">
                    <span class="text-slate-500 text-xs">Nama Lengkap</span>
                    <span class="font-bold text-[#0B2A5B]">{{ $registration->full_name }}</span>
                </div>
                <div class="flex justify-between items-center gap-2">
                    <span class="text-slate-500 text-xs">Gelombang</span>
                    <span class="font-semibold text-slate-800">{{ $registration->wave->name ?? '-' }}</span>
                </div>
                <div class="flex justify-between items-center gap-2">
                    <span class="text-slate-500 text-xs">NISN</span>
                    <span class="font-semibold text-slate-800 font-mono">{{ $registration->nisn ?: '-' }}</span>
                </div>
                <div class="flex justify-between items-center gap-2">
                    <span class="text-slate-500 text-xs">Tanggal Lahir</span>
                    <span class="font-semibold text-slate-800">{{ $registration->birth_date->format('d M Y') }}</span>
                </div>
                <div class="flex justify-between items-center gap-2">
                    <span class="text-slate-500 text-xs">Jenis Kelamin</span>
                    <span class="font-semibold text-slate-800">{{ $registration->gender }}</span>
                </div>
            </div>

            <div class="mt-6 text-center">
                <div class="inline-block bg-[#EEF4FF] p-4 rounded-lg border border-blue-100">
                    <div class="h-24 w-24 bg-white flex items-center justify-center rounded border border-blue-100">
                        <div class="text-center">
                            <i class="fas fa-qrcode text-slate-300 text-4xl block mb-1"></i>
                            <span class="text-[8px] text-slate-500 font-mono block">{{ $registration->registration_number }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-5 text-center border-t border-dashed border-blue-200 pt-4">
                <p class="text-[11px] text-slate-500">Dicetak pada: {{ now()->format('d M Y H:i') }}</p>
                <p class="text-[11px] text-[#0B2A5B] mt-0.5 font-semibold">SDN 2 Karangsari - {{ $registration->wave->name ?? 'PPDB' }}</p>
            </div>
        </div>
    </div>
</body>
</html>
