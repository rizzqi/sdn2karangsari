<?php

namespace App\Services;

use App\Models\ClassRoom;
use App\Models\Student;
use Carbon\Carbon;
use PhpOffice\PhpSpreadsheet\IOFactory;
use PhpOffice\PhpSpreadsheet\Shared\Date as ExcelDate;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Fill;

class StudentImportService
{
    /**
     * Generate template Spreadsheet for Student Import.
     */
    public function generateTemplate(): Spreadsheet
    {
        $spreadsheet = new Spreadsheet();
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Format Import Siswa');

        // Headers
        $headers = [
            'A1' => 'NIS / NIPD',
            'B1' => 'NISN',
            'C1' => 'Nama Siswa',
            'D1' => 'Kelas',
            'E1' => 'JK (L/P)',
            'F1' => 'Tanggal Lahir',
            'G1' => 'Status (Aktif/Nonaktif)',
        ];

        foreach ($headers as $cell => $value) {
            $sheet->setCellValue($cell, $value);
        }

        // Header styling
        $sheet->getStyle('A1:G1')->applyFromArray([
            'font' => [
                'bold' => true,
                'color' => ['rgb' => 'FFFFFF'],
                'size' => 11,
            ],
            'fill' => [
                'fillType' => Fill::FILL_SOLID,
                'startColor' => ['rgb' => '1E40AF'],
            ],
            'alignment' => [
                'horizontal' => Alignment::HORIZONTAL_CENTER,
                'vertical' => Alignment::VERTICAL_CENTER,
            ],
        ]);
        $sheet->getRowDimension(1)->setRowHeight(28);

        // Fetch available classes for example
        $classes = ClassRoom::active()->sorted()->pluck('name')->toArray();
        $sampleClass = !empty($classes) ? $classes[0] : 'Kelas 1';

        // Sample rows
        $sampleData = [
            ['2237', '0142024201', 'ABIDZAR AZKA AL GIFRAN', $sampleClass, 'L', '2014-03-13', 'Aktif'],
            ['2274', '3141603806', 'ABIGAIL NOSTRADAMUS DIVARI', $sampleClass, 'P', '2014-07-06', 'Aktif'],
        ];

        $rowIdx = 2;
        foreach ($sampleData as $row) {
            $sheet->setCellValueExplicit('A' . $rowIdx, $row[0], \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
            $sheet->setCellValueExplicit('B' . $rowIdx, $row[1], \PhpOffice\PhpSpreadsheet\Cell\DataType::TYPE_STRING);
            $sheet->setCellValue('C' . $rowIdx, $row[2]);
            $sheet->setCellValue('D' . $rowIdx, $row[3]);
            $sheet->setCellValue('E' . $rowIdx, $row[4]);
            $sheet->setCellValue('F' . $rowIdx, $row[5]);
            $sheet->setCellValue('G' . $rowIdx, $row[6]);
            $rowIdx++;
        }

        // Auto width
        foreach (range('A', 'G') as $col) {
            $sheet->getColumnDimension($col)->setAutoSize(true);
        }

        // Petunjuk Sheet
        $helpSheet = $spreadsheet->createSheet();
        $helpSheet->setTitle('Daftar Kelas & Petunjuk');
        $helpSheet->setCellValue('A1', 'PETUNJUK PENGISIAN IMPORT DATA SISWA');
        $helpSheet->getStyle('A1')->getFont()->setBold(true)->setSize(13);

        $instructions = [
            '1. File Excel bawaan Dapodik (kolom NIPD, Nama, JK, NISN, Tanggal Lahir) bisa langsung diupload.',
            '2. NIPD / NIS wajib ada dan unik untuk setiap siswa.',
            '3. NISN bersifat opsional (boleh terisi atau kosong).',
            '4. Jika file Dapodik tidak memiliki kolom Kelas, Anda dapat memilih "Pilih Kelas Tujuan" di halaman web sebelum klik Upload.',
            '5. Format tanggal lahir mendukung format YYYY-MM-DD maupun format Tanggal Excel.',
        ];

        $instRow = 3;
        foreach ($instructions as $inst) {
            $helpSheet->setCellValue('A' . $instRow, $inst);
            $instRow++;
        }

        $helpSheet->setCellValue('A' . ($instRow + 1), 'DAFTAR NAMA KELAS DI SISTEM:');
        $helpSheet->getStyle('A' . ($instRow + 1))->getFont()->setBold(true);

        $clsRow = $instRow + 3;
        $helpSheet->setCellValue('A' . ($clsRow - 1), 'Nama Kelas');
        $helpSheet->setCellValue('B' . ($clsRow - 1), 'Tingkat (Grade)');
        $helpSheet->getStyle('A' . ($clsRow - 1) . ':B' . ($clsRow - 1))->applyFromArray([
            'font' => ['bold' => true, 'color' => ['rgb' => 'FFFFFF']],
            'fill' => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '059669']],
        ]);

        $allClasses = ClassRoom::sorted()->get();
        foreach ($allClasses as $cls) {
            $helpSheet->setCellValue('A' . $clsRow, $cls->name);
            $helpSheet->setCellValue('B' . $clsRow, 'Kelas ' . $cls->grade);
            $clsRow++;
        }

        $helpSheet->getColumnDimension('A')->setAutoSize(true);
        $helpSheet->getColumnDimension('B')->setAutoSize(true);

        $spreadsheet->setActiveSheetIndex(0);

        return $spreadsheet;
    }

    /**
     * Import students from uploaded Excel file.
     * Supports standard templates AND Dapodik format (Daftar Peserta Didik).
     */
    public function import(string $filePath, ?int $defaultClassId = null): array
    {
        $spreadsheet = IOFactory::load($filePath);
        $sheet = $spreadsheet->getActiveSheet();
        $highestRow = $sheet->getHighestRow();
        $highestCol = $sheet->getHighestColumn();

        $successCount = 0;
        $errors = [];

        // Preload classes for fast lookup
        $classes = ClassRoom::all();
        $classMap = [];
        foreach ($classes as $cls) {
            $classMap[mb_strtolower(trim($cls->name))] = $cls->id;
            // Map "1", "2", "3" to Grade
            $classMap[(string)$cls->grade] = $cls->id;
            $classMap['kelas ' . $cls->grade] = $cls->id;
            $classMap['kls ' . $cls->grade] = $cls->id;
            $classMap['rombel ' . $cls->grade] = $cls->id;
            $classMap['tingkat ' . $cls->grade] = $cls->id;
        }

        // Detect Header Row and Column Indexes
        $headerRow = null;
        $colIndex = [
            'nis' => null,
            'nisn' => null,
            'name' => null,
            'class' => null,
            'gender' => null,
            'birth_date' => null,
            'status' => null,
        ];

        // Search through the first 15 rows to find the table header
        for ($r = 1; $r <= min(15, $highestRow); $r++) {
            $rowValues = $sheet->rangeToArray("A{$r}:{$highestCol}{$r}", null, true, true, true);
            $cells = $rowValues[$r] ?? [];

            foreach ($cells as $colKey => $cellVal) {
                if (empty($cellVal)) continue;
                $clean = mb_strtolower(trim((string)$cellVal));

                if (in_array($clean, ['nama', 'nama peserta didik', 'nama siswa', 'nama lengkap'])) {
                    $colIndex['name'] = $colKey;
                } elseif (in_array($clean, ['nipd', 'nis', 'no. induk', 'nomor induk', 'nis / nipd', 'nipd / nis'])) {
                    $colIndex['nis'] = $colKey;
                } elseif (in_array($clean, ['nisn', 'nomor nisn'])) {
                    $colIndex['nisn'] = $colKey;
                } elseif (in_array($clean, ['jk', 'jenis kelamin', 'l/p', 'jk (l/p)'])) {
                    $colIndex['gender'] = $colKey;
                } elseif (in_array($clean, ['tanggal lahir', 'tgl lahir', 'tgl_lahir', 'birth date'])) {
                    $colIndex['birth_date'] = $colKey;
                } elseif (
                    in_array($clean, ['kelas', 'rombongan belajar', 'rombel', 'tingkat', 'nama rombel', 'rombel saat ini', 'rombongan belajar saat ini']) ||
                    str_contains($clean, 'rombel') || 
                    str_contains($clean, 'rombongan belajar') ||
                    str_contains($clean, 'kelas')
                ) {
                    $colIndex['class'] = $colKey;
                } elseif (in_array($clean, ['status', 'status siswa'])) {
                    $colIndex['status'] = $colKey;
                }
            }

            // If we found at least 'name' and ('nis' or 'nisn'), we have identified the header row
            if ($colIndex['name'] && ($colIndex['nis'] || $colIndex['nisn'])) {
                $headerRow = $r;
                break;
            }
        }

        // Fallback to default columns A-G if header row was not auto-detected
        if (!$headerRow) {
            $headerRow = 1;
            $colIndex = [
                'nis' => 'A',
                'nisn' => 'B',
                'name' => 'C',
                'class' => 'D',
                'gender' => 'E',
                'birth_date' => 'F',
                'status' => 'G',
            ];
        }

        // Process data rows
        for ($row = $headerRow + 1; $row <= $highestRow; $row++) {
            $nameCell = $colIndex['name'] ? $sheet->getCell($colIndex['name'] . $row) : null;
            $name = $nameCell ? trim((string)$nameCell->getValue()) : '';

            $nisCell = $colIndex['nis'] ? $sheet->getCell($colIndex['nis'] . $row) : null;
            $nis = $nisCell ? trim((string)$nisCell->getFormattedValue()) : '';

            $nisnCell = $colIndex['nisn'] ? $sheet->getCell($colIndex['nisn'] . $row) : null;
            $nisn = $nisnCell ? trim((string)$nisnCell->getFormattedValue()) : '';

            $genderCell = $colIndex['gender'] ? $sheet->getCell($colIndex['gender'] . $row) : null;
            $genderRaw = $genderCell ? strtoupper(trim((string)$genderCell->getValue())) : '';

            $birthDateCell = $colIndex['birth_date'] ? $sheet->getCell($colIndex['birth_date'] . $row) : null;
            $birthDateRaw = $birthDateCell ? $birthDateCell->getValue() : null;

            $classCell = $colIndex['class'] ? $sheet->getCell($colIndex['class'] . $row) : null;
            $className = $classCell ? trim((string)$classCell->getValue()) : '';

            $statusCell = $colIndex['status'] ? $sheet->getCell($colIndex['status'] . $row) : null;
            $statusRaw = $statusCell ? strtolower(trim((string)$statusCell->getValue())) : '';

            // Skip empty rows or footer rows (like page count, totals)
            if (empty($name) && empty($nis) && empty($nisn)) {
                continue;
            }

            // Skip row if it looks like a subheader / footer row
            if (mb_stripos($name, 'total') !== false || mb_stripos($name, 'peserta didik') !== false) {
                continue;
            }

            $rowErrors = [];

            // If NIS empty but NISN exists, fallback NIS = NISN
            if (empty($nis) && !empty($nisn)) {
                $nis = $nisn;
            }

            if (empty($name)) {
                $rowErrors[] = 'Nama peserta didik wajib diisi';
            }

            if (empty($nis)) {
                $rowErrors[] = 'NIPD / NIS wajib diisi';
            } elseif (Student::where('nis', $nis)->exists()) {
                $rowErrors[] = "NIPD / NIS '{$nis}' sudah terdaftar di sistem";
            }

            // Determine class automatically from Excel column, or fallback to selected default
            $classId = null;
            if (!empty($className)) {
                $lowerName = mb_strtolower($className);
                if (isset($classMap[$lowerName])) {
                    $classId = $classMap[$lowerName];
                } else {
                    // Try to match digits if present (e.g. "Kelas 1", "Rombel 1", "1A" -> grade 1)
                    if (preg_match('/[1-6]/', $className, $matches)) {
                        $gradeNum = $matches[0];
                        if (isset($classMap[$gradeNum])) {
                            $classId = $classMap[$gradeNum];
                        }
                    }

                    if (!$classId) {
                        $rowErrors[] = "Rombel / Kelas '{$className}' tidak ditemukan di sistem";
                    }
                }
            }

            // If Excel row didn't specify class, use the selected form default
            if (!$classId && $defaultClassId) {
                $classId = $defaultClassId;
            }

            if (!$classId) {
                $rowErrors[] = 'Rombel / Kelas belum ditentukan (tidak ada kolom Rombel di file & tidak memilih rombel di form)';
            }

            // Gender
            $gender = 'L';
            if ($genderRaw === 'L' || str_starts_with($genderRaw, 'LAKI')) {
                $gender = 'L';
            } elseif ($genderRaw === 'P' || str_starts_with($genderRaw, 'PEREM')) {
                $gender = 'P';
            } elseif (!empty($genderRaw)) {
                $rowErrors[] = "Jenis kelamin harus 'L' atau 'P'";
            }

            // Birth date
            $birthDate = null;
            if (!empty($birthDateRaw)) {
                try {
                    if (is_numeric($birthDateRaw)) {
                        $birthDate = Carbon::instance(ExcelDate::excelToDateTimeObject((float)$birthDateRaw))->format('Y-m-d');
                    } else {
                        $birthDate = Carbon::parse($birthDateRaw)->format('Y-m-d');
                    }
                } catch (\Exception $e) {
                    $rowErrors[] = "Format tanggal lahir tidak valid (gunakan YYYY-MM-DD)";
                }
            }

            // Status
            $isActive = true;
            if ($statusRaw === 'nonaktif' || $statusRaw === 'tidak aktif' || $statusRaw === '0' || $statusRaw === 'false') {
                $isActive = false;
            }

            // If error, record and skip
            if (!empty($rowErrors)) {
                $errors[] = [
                    'row' => $row,
                    'name' => $name ?: "Baris {$row}",
                    'errors' => $rowErrors,
                ];
                continue;
            }

            // Insert to DB
            Student::create([
                'class_id' => $classId,
                'nis' => $nis,
                'nisn' => $nisn ?: null,
                'name' => $name,
                'birth_date' => $birthDate,
                'gender' => $gender,
                'is_active' => $isActive,
                'sort_order' => 0,
            ]);

            $successCount++;
        }

        return [
            'success_count' => $successCount,
            'errors' => $errors,
        ];
    }
}
