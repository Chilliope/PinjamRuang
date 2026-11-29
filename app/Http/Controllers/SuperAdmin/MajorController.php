<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Major;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class MajorController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');

        $majors = Major::query()
            ->when($search, function ($query, $search) {
                $query->where('major', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(9)
            ->withQueryString();

        return view('super_admin.majors.index', compact('majors'));
    }

    public function create()
    {
        return view('super_admin.majors.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'major' => ['required', 'string', 'max:100', 'unique:majors,major'],
        ], [
            'major.required' => 'Nama jurusan wajib diisi.',
            'major.max' => 'Nama jurusan maksimal 100 karakter.',
            'major.unique' => 'Nama jurusan sudah terdaftar.',
        ]);

        Major::create($validated);

        return redirect()
            ->route('super-admin.majors.index')
            ->with('success', 'Jurusan berhasil ditambahkan.');
    }

    public function edit(Major $major)
    {
        return view('super_admin.majors.edit', compact('major'));
    }

    public function update(Request $request, Major $major)
    {
        $validated = $request->validate([
            'major' => [
                'required',
                'string',
                'max:100',
                Rule::unique('majors', 'major')->ignore($major->id),
            ],
        ], [
            'major.required' => 'Nama jurusan wajib diisi.',
            'major.max' => 'Nama jurusan maksimal 100 karakter.',
            'major.unique' => 'Nama jurusan sudah digunakan.',
        ]);

        $major->update($validated);

        return redirect()
            ->route('super-admin.majors.index')
            ->with('success', 'Jurusan berhasil diperbarui.');
    }

    public function destroy(Major $major)
    {
        if ($major->buildings()->exists()) {
            return redirect()
                ->route('super-admin.majors.index')
                ->with('error', 'Jurusan tidak dapat dihapus karena masih memiliki gedung.');
        }

        $major->delete();

        return redirect()
            ->route('super-admin.majors.index')
            ->with('success', 'Jurusan berhasil dihapus.');
    }
}
