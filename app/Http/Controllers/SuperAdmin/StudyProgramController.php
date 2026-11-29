<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\StudyProgram;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class StudyProgramController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');

        $studyPrograms = StudyProgram::query()
            ->when($search, function ($query, $search) {
                $query->where(function ($query) use ($search) {
                    $query->where('study_program', 'like', "%{$search}%")
                        ->orWhere('code', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(9)
            ->withQueryString();

        return view('super_admin.study_programs.index', compact('studyPrograms'));
    }

    public function create()
    {
        return view('super_admin.study_programs.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'study_program' => [
                'required',
                'string',
                'max:150',
            ],
            'code' => [
                'required',
                'string',
                'max:20',
                'unique:study_programs,code',
            ],
        ], [
            'study_program.required' => 'Nama program studi wajib diisi.',
            'study_program.max' => 'Nama program studi maksimal 150 karakter.',
            'code.required' => 'Kode program studi wajib diisi.',
            'code.max' => 'Kode program studi maksimal 20 karakter.',
            'code.unique' => 'Kode program studi sudah digunakan.',
        ]);

        StudyProgram::create($validated);

        return redirect()
            ->route('super-admin.study-programs.index')
            ->with('success', 'Program studi berhasil ditambahkan.');
    }

    public function edit(StudyProgram $studyProgram)
    {
        return view(
            'super_admin.study_programs.edit',
            compact('studyProgram')
        );
    }

    public function update(Request $request, StudyProgram $studyProgram)
    {
        $validated = $request->validate([
            'study_program' => [
                'required',
                'string',
                'max:150',
            ],
            'code' => [
                'required',
                'string',
                'max:20',
                Rule::unique('study_programs', 'code')
                    ->ignore($studyProgram->id),
            ],
        ], [
            'study_program.required' => 'Nama program studi wajib diisi.',
            'study_program.max' => 'Nama program studi maksimal 150 karakter.',
            'code.required' => 'Kode program studi wajib diisi.',
            'code.max' => 'Kode program studi maksimal 20 karakter.',
            'code.unique' => 'Kode program studi sudah digunakan.',
        ]);

        $studyProgram->update($validated);

        return redirect()
            ->route('super-admin.study-programs.index')
            ->with('success', 'Program studi berhasil diperbarui.');
    }

    public function destroy(StudyProgram $studyProgram)
    {
        if ($studyProgram->classes()->exists()) {
            return redirect()
                ->route('super-admin.study-programs.index')
                ->with('error', 'Program studi tidak dapat dihapus karena masih memiliki kelas.');
        }

        $studyProgram->delete();

        return redirect()
            ->route('super-admin.study-programs.index')
            ->with('success', 'Program studi berhasil dihapus.');
    }
}
