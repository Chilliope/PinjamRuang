<?php

namespace App\Http\Controllers\SuperAdmin;

use App\Http\Controllers\Controller;
use App\Models\Building;
use App\Models\SchoolClass;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');

        $users = User::with(['schoolClass', 'buildings'])
            // Jika sebelumnya ada filter untuk mengecualikan super_admin,
            // pertahankan filter tersebut di sini.
            ->when($search, function ($query, $search) {
                $query->where(function ($query) use ($search) {
                    $query->where('fullname', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('role', 'like', "%{$search}%")
                        ->orWhereHas('schoolClass', function ($classQuery) use ($search) {
                            $classQuery->where('name', 'like', "%{$search}%");
                        })
                        ->orWhereHas('buildings', function ($buildingQuery) use ($search) {
                            $buildingQuery->where('building', 'like', "%{$search}%");
                        });
                });
            })
            ->latest()
            ->paginate(9)
            ->withQueryString();

        return view('super_admin.users.index', compact('users'));
    }

    public function create()
    {
        $classes = SchoolClass::with('studyProgram')
            ->orderBy('name')
            ->get();

        $buildings = Building::with('major')
            ->orderBy('building')
            ->get();

        return view('super_admin.users.create', compact(
            'classes',
            'buildings'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'fullname' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
            'role' => ['required', Rule::in(['admin', 'student'])],
            'class_id' => [
                'nullable',
                'required_if:role,student',
                'exists:classes,id',
            ],
            'building_ids' => [
                'nullable',
                'required_if:role,admin',
                'array',
            ],
            'building_ids.*' => ['exists:buildings,id'],
        ]);

        DB::transaction(function () use ($validated) {
            $user = User::create([
                'fullname' => $validated['fullname'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
                'role' => $validated['role'],
                'class_id' => $validated['role'] === 'student'
                    ? $validated['class_id']
                    : null,
            ]);

            if ($validated['role'] === 'admin') {
                $user->buildings()->sync($validated['building_ids']);
            }
        });

        return redirect()
            ->route('super-admin.users.index')
            ->with('success', 'Pengguna berhasil ditambahkan.');
    }

    public function edit(User $user)
    {
        abort_if(
            !in_array($user->role, ['admin', 'student']),
            403,
            'Akun ini tidak dapat diubah melalui halaman ini.'
        );

        $classes = SchoolClass::with('studyProgram')
            ->orderBy('name')
            ->get();

        $buildings = Building::with('major')
            ->orderBy('building')
            ->get();

        $selectedBuildings = $user->buildings()
            ->pluck('buildings.id')
            ->toArray();

        return view('super_admin.users.edit', compact(
            'user',
            'classes',
            'buildings',
            'selectedBuildings'
        ));
    }

    public function update(Request $request, User $user)
    {
        abort_if(
            !in_array($user->role, ['admin', 'student']),
            403,
            'Akun ini tidak dapat diubah melalui halaman ini.'
        );

        $validated = $request->validate([
            'fullname' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'password' => ['nullable', 'string', 'min:8'],
            'role' => ['required', Rule::in(['admin', 'student'])],
            'class_id' => [
                'nullable',
                'required_if:role,student',
                'exists:classes,id',
            ],
            'building_ids' => [
                'nullable',
                'required_if:role,admin',
                'array',
            ],
            'building_ids.*' => ['exists:buildings,id'],
        ]);

        DB::transaction(function () use ($validated, $user) {
            $data = [
                'fullname' => $validated['fullname'],
                'email' => $validated['email'],
                'role' => $validated['role'],
                'class_id' => $validated['role'] === 'student'
                    ? $validated['class_id']
                    : null,
            ];

            if (!empty($validated['password'])) {
                $data['password'] = Hash::make($validated['password']);
            }

            $user->update($data);

            if ($validated['role'] === 'admin') {
                $user->buildings()->sync($validated['building_ids']);
            } else {
                $user->buildings()->detach();
            }
        });

        return redirect()
            ->route('super-admin.users.index')
            ->with('success', 'Pengguna berhasil diperbarui.');
    }

    public function destroy(User $user)
    {
        if (!in_array($user->role, ['admin', 'student'])) {
            return back()->with(
                'error',
                'Akun Super Admin tidak dapat dihapus melalui halaman ini.'
            );
        }

        if ($user->roomRequests()->exists()) {
            return back()->with(
                'error',
                'Pengguna tidak dapat dihapus karena memiliki riwayat pengajuan ruangan.'
            );
        }

        $user->delete();

        return redirect()
            ->route('super-admin.users.index')
            ->with('success', 'Pengguna berhasil dihapus.');
    }
}
