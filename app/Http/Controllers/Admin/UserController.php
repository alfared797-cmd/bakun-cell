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
        $search = $request->query('search');
        
        $query = User::query();
        
        if ($role && in_array($role, ['customer', 'teknisi', 'kurir'])) {
            $query->where('role', $role);
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        $users = $query->latest()->paginate(5)->withQueryString();
        
        $totalUsers = User::count();
        $totalPelanggan = User::where('role', 'customer')->count();
        $totalTeknisi = User::where('role', 'teknisi')->count();
        $totalKurir = User::where('role', 'kurir')->count();
        $newThisMonth = User::whereMonth('created_at', now()->month)
                            ->whereYear('created_at', now()->year)
                            ->count();

        return view('admin.users.index', compact(
            'users', 'totalUsers', 'totalPelanggan', 'totalTeknisi', 'totalKurir', 'newThisMonth', 'role'
        ));
    }

    public function destroy(User $user)
    {
        $user->delete();
        return redirect()->route('admin.users.index')->with('success', 'User deleted successfully.');
    }

    public function createTeknisi()
    {
        return view('admin.users.create_teknisi');
    }

    public function storeTeknisi(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'phone' => ['nullable', 'string', 'max:20'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'role' => 'teknisi',
            'password' => \Illuminate\Support\Facades\Hash::make($request->password),
        ]);

        return redirect()->route('admin.users.index', ['role' => 'teknisi'])
            ->with('success', 'Akun teknisi berhasil ditambahkan.');
    }

    public function editTeknisi(User $user)
    {
        if ($user->role !== 'teknisi') {
            abort(404);
        }
        return view('admin.users.edit_teknisi', compact('user'));
    }

    public function updateTeknisi(Request $request, User $user)
    {
        if ($user->role !== 'teknisi') {
            abort(404);
        }

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'phone' => ['nullable', 'string', 'max:20'],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
        ];

        if ($request->filled('password')) {
            $data['password'] = \Illuminate\Support\Facades\Hash::make($request->password);
        }

        $user->update($data);

        return redirect()->route('admin.users.index', ['role' => 'teknisi'])
            ->with('success', 'Akun teknisi berhasil diperbarui.');
    }

    // ============ KURIR METHODS ============

    public function createKurir()
    {
        return view('admin.users.create_kurir');
    }

    public function storeKurir(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'phone' => ['nullable', 'string', 'max:20'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'role' => 'kurir',
            'password' => \Illuminate\Support\Facades\Hash::make($request->password),
        ]);

        return redirect()->route('admin.users.index', ['role' => 'kurir'])
            ->with('success', 'Akun kurir berhasil ditambahkan.');
    }

    public function editKurir(User $user)
    {
        if ($user->role !== 'kurir') {
            abort(404);
        }
        return view('admin.users.edit_kurir', compact('user'));
    }

    public function updateKurir(Request $request, User $user)
    {
        if ($user->role !== 'kurir') {
            abort(404);
        }

        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email,' . $user->id],
            'phone' => ['nullable', 'string', 'max:20'],
            'password' => ['nullable', 'string', 'min:8', 'confirmed'],
        ]);

        $data = [
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
        ];

        if ($request->filled('password')) {
            $data['password'] = \Illuminate\Support\Facades\Hash::make($request->password);
        }

        $user->update($data);

        return redirect()->route('admin.users.index', ['role' => 'kurir'])
            ->with('success', 'Akun kurir berhasil diperbarui.');
    }
}
