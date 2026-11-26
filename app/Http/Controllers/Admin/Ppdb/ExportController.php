<?php

namespace App\Http\Controllers\Admin\Ppdb;

use App\Http\Controllers\Controller;
use App\Models\PpdbRegistration;
use App\Models\PpdbWave;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;

class ExportController extends Controller
{
    public function index()
    {
        $waves = PpdbWave::orderByDesc('created_at')->get();
        $totalRegistrations = PpdbRegistration::count();

        return view('admin.ppdb.export', compact('waves', 'totalRegistrations'));
    }

    public function export(Request $request)
    {
        $request->validate([
            'wave_id' => 'nullable|exists:ppdb_waves,id',
            'status' => 'nullable|string',
        ]);

        $query = PpdbRegistration::query()->with('wave');

        $wave = null;
        if ($waveId = $request->input('wave_id')) {
            $wave = PpdbWave::find($waveId);
            $query->where('ppdb_wave_id', $waveId);
        }

        if ($status = $request->input('status')) {
            $query->byStatus($status);
        }

        $registrations = $query->orderBy('registration_number')->get();

        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Rekap PPDB');

        $headers = [
            'No.',
            'No. Registrasi',
            'Gelombang',
            'Nama Calon Siswa',
            'NIK',
            'NISN',
            'Tempat Lahir',
            'Tanggal Lahir',
            'Jenis Kelamin',
            'Agama',
            'Alamat Lengkap',
            'No. WhatsApp / HP',
            'Email',
            'Nama Ayah',
            'Pekerjaan Ayah',
            'Pendidikan Ayah',
            'Nama Ibu',
            'Pekerjaan Ibu',
            'Pendidikan Ibu',
            'Penghasilan Orang Tua',
            'Asal Sekolah',
            'Tahun Lulus',
            'Status Seleksi',
            'Catatan Admin',
            'Tanggal Submit',
        ];

        $sheet->fromArray($headers, null, 'A1');

        // Style header row
        $headerRange = 'A1:Y1';
        $sheet->getStyle($headerRange)->applyFromArray([
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF'], 'size' => 11],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '059669']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
        ]);
        $sheet->getRowDimension(1)->setRowHeight(28);

        $rowNumber = 2;
        foreach ($registrations as $idx => $reg) {
            $sheet->setCellValue('A' . $rowNumber, $idx + 1);
            $sheet->setCellValueExplicit('B' . $rowNumber, (string)$reg->registration_number, \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
            $sheet->setCellValue('C' . $rowNumber, $reg->wave?->name ?? '-');
            $sheet->setCellValue('D' . $rowNumber, $reg->full_name);
            $sheet->setCellValueExplicit('E' . $rowNumber, (string)($reg->nik ?? ''), \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
            $sheet->setCellValueExplicit('F' . $rowNumber, (string)($reg->nisn ?? ''), \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
            $sheet->setCellValue('G' . $rowNumber, $reg->birth_place ?? '-');
            $sheet->setCellValue('H' . $rowNumber, $reg->birth_date ? $reg->birth_date->format('d/m/Y') : '-');
            $sheet->setCellValue('I' . $rowNumber, $reg->gender ?? '-');
            $sheet->setCellValue('J' . $rowNumber, $reg->religion ?? '-');
            $sheet->setCellValue('K' . $rowNumber, $reg->address ?? '-');
            $sheet->setCellValueExplicit('L' . $rowNumber, (string)($reg->phone ?? ''), \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
            $sheet->setCellValue('M' . $rowNumber, $reg->email ?? '-');
            $sheet->setCellValue('N' . $rowNumber, $reg->father_name ?? '-');
            $sheet->setCellValue('O' . $rowNumber, $reg->father_job ?? '-');
            $sheet->setCellValue('P' . $rowNumber, $reg->father_education ?? '-');
            $sheet->setCellValue('Q' . $rowNumber, $reg->mother_name ?? '-');
            $sheet->setCellValue('R' . $rowNumber, $reg->mother_job ?? '-');
            $sheet->setCellValue('S' . $rowNumber, $reg->mother_education ?? '-');
            $sheet->setCellValue('T' . $rowNumber, $reg->parent_income ?? '-');
            $sheet->setCellValue('U' . $rowNumber, $reg->previous_school ?? '-');
            $sheet->setCellValue('V' . $rowNumber, $reg->graduation_year ?? '-');
            $sheet->setCellValue('W' . $rowNumber, $reg->statusLabel());
            $sheet->setCellValue('X' . $rowNumber, $reg->admin_note ?? '-');
            $sheet->setCellValue('Y' . $rowNumber, $reg->submitted_at ? $reg->submitted_at->format('d/m/Y H:i') : ($reg->created_at ? $reg->created_at->format('d/m/Y H:i') : '-'));
            
            // Format column alignments
            $sheet->getStyle('A' . $rowNumber)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle('B' . $rowNumber)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle('E' . $rowNumber)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle('F' . $rowNumber)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle('H' . $rowNumber)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle('I' . $rowNumber)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle('W' . $rowNumber)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
            $sheet->getStyle('Y' . $rowNumber)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);

            $rowNumber++;
        }

        // Apply borders to table
        if ($rowNumber > 2) {
            $sheet->getStyle('A1:Y' . ($rowNumber - 1))->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);
        }

        foreach (range('A', 'Y') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        $waveSlug = $wave ? Str::slug($wave->name) : 'semua_gelombang';
        $filename = 'rekap_ppdb_' . $waveSlug . '_' . now()->format('Ymd_His') . '.xlsx';
        
        $tempDir = storage_path('app/temp');
        if (!file_exists($tempDir)) {
            mkdir($tempDir, 0755, true);
        }
        $path = $tempDir . '/' . $filename;

        $writer = new Xlsx($spreadsheet);
        $writer->save($path);

        return response()->download($path, $filename, [
            'Content-Type' => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
        ])->deleteFileAfterSend(true);
    }
}
