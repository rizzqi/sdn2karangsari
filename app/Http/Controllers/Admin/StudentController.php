<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ClassRoom;
use App\Models\Student;
use App\Services\StudentImportService;
use Illuminate\Http\Request;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        $query = Student::with('classRoom');

        if ($search = $request->input('search')) {
            $query->where('name', 'like', "%{$search}%");
        }

        if ($classId = $request->input('class_id')) {
            $query->where('class_id', $classId);
        }

        $students = $query->sorted()->paginate(12)->withQueryString();
        $classes = ClassRoom::active()->sorted()->get();

        return view('admin.students.index', compact('students', 'classes'));
    }

    public function create()
    {
        $classes = ClassRoom::active()->sorted()->get();

        return view('admin.students.create', compact('classes'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'class_id' => 'required|exists:classes,id',
            'nis' => 'nullable|string|max:255|unique:students,nis',
            'nisn' => 'nullable|string|max:255',
            'name' => 'required|string|max:255',
            'birth_date' => 'nullable|date',
            'gender' => 'nullable|in:L,P',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:5120',
            'is_active' => 'nullable|boolean',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $validated['gender'] = $validated['gender'] ?? 'L';
        $validated['is_active'] = $request->has('is_active') ? $request->boolean('is_active') : true;

        if (empty($validated['nis'])) {
            do {
                $autoNis = date('Y') . str_pad(mt_rand(1, 99999), 5, '0', STR_PAD_LEFT);
            } while (Student::where('nis', $autoNis)->exists());
            $validated['nis'] = $autoNis;
        }

        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')->store('students', 'public');
        }

        Student::create($validated);

        return redirect()->route('admin.students.index')
            ->with('success', 'Siswa berhasil ditambahkan.');
    }

    public function edit(Student $student)
    {
        $classes = ClassRoom::active()->sorted()->get();

        return view('admin.students.edit', compact('student', 'classes'));
    }

    public function update(Request $request, Student $student)
    {
        $validated = $request->validate([
            'class_id' => 'required|exists:classes,id',
            'nis' => 'required|string|max:255|unique:students,nis,' . $student->id,
            'nisn' => 'nullable|string|max:255',
            'name' => 'required|string|max:255',
            'birth_date' => 'nullable|date',
            'gender' => 'required|in:L,P',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'is_active' => 'nullable|boolean',
            'sort_order' => 'nullable|integer|min:0',
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')->store('students', 'public');
        }

        $student->update($validated);

        return redirect()->route('admin.students.index')
            ->with('success', 'Siswa berhasil diperbarui.');
    }

    public function destroy(Student $student)
    {
        $student->delete();

        return redirect()->route('admin.students.index')
            ->with('success', 'Siswa berhasil dihapus.');
    }

    public function destroyAll(Request $request)
    {
        if ($classId = $request->input('class_id')) {
            $class = ClassRoom::findOrFail($classId);
            $count = Student::where('class_id', $classId)->count();
            Student::where('class_id', $classId)->delete();

            return redirect()->route('admin.students.index')
                ->with('success', "Berhasil menghapus {$count} data siswa dari {$class->name}.");
        }

        $count = Student::count();
        Student::truncate();

        return redirect()->route('admin.students.index')
            ->with('success', "Berhasil menghapus seluruh ({$count}) data siswa.");
    }

    public function importForm()
    {
        $classes = ClassRoom::active()->sorted()->get();

        return view('admin.students.import', compact('classes'));
    }

    public function downloadTemplate(StudentImportService $service)
    {
        $spreadsheet = $service->generateTemplate();
        $writer = new Xlsx($spreadsheet);

        $filename = 'template_import_siswa_' . date('Ymd_His') . '.xlsx';
        $tempPath = storage_path('app/temp_' . $filename);

        $writer->save($tempPath);

        return response()->download($tempPath, $filename)->deleteFileAfterSend(true);
    }

    public function import(Request $request, StudentImportService $service)
    {
        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls,csv|max:5120',
            'default_class_id' => 'nullable|exists:classes,id',
        ]);

        $file = $request->file('file');
        $defaultClassId = $request->filled('default_class_id') ? (int) $request->input('default_class_id') : null;

        $result = $service->import($file->getRealPath(), $defaultClassId);

        $successCount = $result['success_count'];
        $errors = $result['errors'];

        if ($successCount === 0 && !empty($errors)) {
            return back()->with('import_errors', $errors)->with('error', 'Tidak ada data siswa yang berhasil diimport. Silakan periksa daftar kesalahan di bawah.');
        }

        if (!empty($errors)) {
            return redirect()->route('admin.students.index')
                ->with('import_errors', $errors)
                ->with('warning', "Berhasil mengimport {$successCount} siswa, namun terdapat " . count($errors) . " baris yang dilewati karena kesalahan format/data.");
        }

        return redirect()->route('admin.students.index')
            ->with('success', "Berhasil mengimport {$successCount} data siswa!");
    }
}
