<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $role = $request->query('role');
        
        $query = User::query();
        
        if ($role && in_array($role, ['customer', 'teknisi'])) {
            $query->where('role', $role);
        }

        $users = $query->latest()->paginate(10);
        
        $totalUsers = User::count();
        $totalPelanggan = User::where('role', 'customer')->count();
        $totalTeknisi = User::where('role', 'teknisi')->count();
        $newThisMonth = User::whereMonth('created_at', now()->month)
                            ->whereYear('created_at', now()->year)
                            ->count();

        return view('admin.users.index', compact(
            'users', 'totalUsers', 'totalPelanggan', 'totalTeknisi', 'newThisMonth', 'role'
        ));
    }

    public function destroy(User $user)
    {
        $user->delete();
        return redirect()->route('admin.users.index')->with('success', 'User deleted successfully.');
    }
}
