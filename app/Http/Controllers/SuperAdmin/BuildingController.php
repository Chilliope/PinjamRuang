<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Building;
use App\Models\Major;
use Illuminate\Http\Request;

class BuildingController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');

        $buildings = Building::with('major')
            ->when($search, function ($query, $search) {
                $query->where(function ($query) use ($search) {
                    $query->where('building', 'like', "%{$search}%")
                        ->orWhereHas('major', function ($majorQuery) use ($search) {
                            $majorQuery->where('major', 'like', "%{$search}%");
                        });
                });
            })
            ->latest()
            ->paginate(9)
            ->withQueryString();

        return view('super_admin.buildings.index', compact('buildings'));
    }

    public function create()
    {
        $majors = Major::orderBy('major')->get();

        return view(
            'super_admin.buildings.create',
            compact('majors')
        );
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'building' => ['required', 'string', 'max:100'],
            'major_id' => ['required', 'exists:majors,id'],
        ], [
            'building.required' => 'Nama gedung wajib diisi.',
            'building.max' => 'Nama gedung maksimal 100 karakter.',
            'major_id.required' => 'Jurusan wajib dipilih.',
            'major_id.exists' => 'Jurusan yang dipilih tidak valid.',
        ]);

        Building::create($validated);

        return redirect()
            ->route('super-admin.buildings.index')
            ->with('success', 'Gedung berhasil ditambahkan.');
    }

    public function edit(Building $building)
    {
        $majors = Major::orderBy('major')->get();

        return view(
            'super_admin.buildings.edit',
            compact('building', 'majors')
        );
    }

    public function update(Request $request, Building $building)
    {
        $validated = $request->validate([
            'building' => ['required', 'string', 'max:100'],
            'major_id' => ['required', 'exists:majors,id'],
        ], [
            'building.required' => 'Nama gedung wajib diisi.',
            'building.max' => 'Nama gedung maksimal 100 karakter.',
            'major_id.required' => 'Jurusan wajib dipilih.',
            'major_id.exists' => 'Jurusan yang dipilih tidak valid.',
        ]);

        $building->update($validated);

        return redirect()
            ->route('super-admin.buildings.index')
            ->with('success', 'Gedung berhasil diperbarui.');
    }

    public function destroy(Building $building)
    {
        if ($building->rooms()->exists()) {
            return redirect()
                ->route('super-admin.buildings.index')
                ->with('error', 'Gedung tidak dapat dihapus karena masih memiliki ruangan.');
        }

        $building->delete();

        return redirect()
            ->route('super-admin.buildings.index')
            ->with('success', 'Gedung berhasil dihapus.');
    }
}
