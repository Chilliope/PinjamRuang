<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\SchoolClass;
use App\Models\StudyProgram;
use Illuminate\Http\Request;

class SchoolClassController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');

        $classes = SchoolClass::with('studyProgram')
            ->when($search, function ($query, $search) {
                $query->where(function ($query) use ($search) {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhereHas('studyProgram', function ($studyProgramQuery) use ($search) {
                            $studyProgramQuery
                                ->where('study_program', 'like', "%{$search}%")
                                ->orWhere('code', 'like', "%{$search}%");
                        });
                });
            })
            ->latest()
            ->paginate(9)
            ->withQueryString();

        return view('super_admin.classes.index', compact('classes'));
    }

    public function create()
    {
        $studyPrograms = StudyProgram::orderBy('study_program')->get();

        return view(
            'super_admin.classes.create',
            compact('studyPrograms')
        );
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'semester' => ['required', 'integer', 'min:1', 'max:255'],
            'study_program_id' => ['required', 'exists:study_programs,id'],
            'name' => ['required', 'string', 'max:100'],
        ], [
            'semester.required' => 'Semester wajib diisi.',
            'semester.integer' => 'Semester harus berupa angka.',
            'semester.min' => 'Semester minimal 1.',
            'semester.max' => 'Semester maksimal 255.',
            'study_program_id.required' => 'Program studi wajib dipilih.',
            'study_program_id.exists' => 'Program studi tidak valid.',
            'name.required' => 'Nama kelas wajib diisi.',
            'name.max' => 'Nama kelas maksimal 100 karakter.',
        ]);

        SchoolClass::create($validated);

        return redirect()
            ->route('super-admin.classes.index')
            ->with('success', 'Kelas berhasil ditambahkan.');
    }

    public function edit(SchoolClass $schoolClass)
    {
        $studyPrograms = StudyProgram::orderBy('study_program')->get();

        return view(
            'super_admin.classes.edit',
            [
                'schoolClass' => $schoolClass,
                'studyPrograms' => $studyPrograms,
            ]
        );
    }

    public function update(Request $request, SchoolClass $schoolClass)
    {
        $validated = $request->validate([
            'semester' => ['required', 'integer', 'min:1', 'max:255'],
            'study_program_id' => ['required', 'exists:study_programs,id'],
            'name' => ['required', 'string', 'max:100'],
        ], [
            'semester.required' => 'Semester wajib diisi.',
            'semester.integer' => 'Semester harus berupa angka.',
            'semester.min' => 'Semester minimal 1.',
            'semester.max' => 'Semester maksimal 255.',
            'study_program_id.required' => 'Program studi wajib dipilih.',
            'study_program_id.exists' => 'Program studi tidak valid.',
            'name.required' => 'Nama kelas wajib diisi.',
            'name.max' => 'Nama kelas maksimal 100 karakter.',
        ]);

        $schoolClass->update($validated);

        return redirect()
            ->route('super-admin.classes.index')
            ->with('success', 'Kelas berhasil diperbarui.');
    }

    public function destroy(SchoolClass $schoolClass)
    {
        if ($schoolClass->users()->exists()) {
            return redirect()
                ->route('super-admin.classes.index')
                ->with('error', 'Kelas tidak dapat dihapus karena masih memiliki pengguna.');
        }

        if ($schoolClass->roomSchedules()->exists()) {
            return redirect()
                ->route('super-admin.classes.index')
                ->with('error', 'Kelas tidak dapat dihapus karena masih digunakan dalam jadwal akademik.');
        }

        $schoolClass->delete();

        return redirect()
            ->route('super-admin.classes.index')
            ->with('success', 'Kelas berhasil dihapus.');
    }
}
