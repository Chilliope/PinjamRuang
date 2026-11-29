<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class DashboardSuperAdminController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->role !== 'super_admin') {
            abort(403, 'Anda tidak memiliki akses.');
        }

        return view('super_admin.index', compact('user'));
    }
}
