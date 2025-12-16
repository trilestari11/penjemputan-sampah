<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Warga;
use App\Models\Petugas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        $users = User::paginate(20);
        return view('admin.users.index', compact('users'));
    }

    public function create()
    {
        return view('admin.users.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6|confirmed',
            'role' => 'required|in:admin,petugas,warga',
        ]);

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => $data['role'],
        ]);

        if ($user->role === 'warga') {
            Warga::create(['user_id' => $user->id]);
        }

        if ($user->role === 'petugas') {
            Petugas::create(['user_id' => $user->id, 'nama' => $user->name]);
        }

        return redirect()->route('admin.users.index')->with('success','User dibuat');
    }

    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,'.$user->id,
            'password' => 'nullable|string|min:6|confirmed',
            'role' => 'required|in:admin,petugas,warga',
        ]);

        $user->name = $data['name'];
        $user->email = $data['email'];
        if (!empty($data['password'])) {
            $user->password = Hash::make($data['password']);
        }
        $user->role = $data['role'];
        $user->save();

        // ensure related models
        if ($user->role === 'warga' && ! $user->warga) {
            Warga::create(['user_id' => $user->id]);
        }
        if ($user->role === 'petugas' && ! $user->petugas) {
            Petugas::create(['user_id' => $user->id, 'nama' => $user->name]);
        }

        return redirect()->route('admin.users.index')->with('success','User diperbarui');
    }

    public function destroy(User $user)
    {
        $user->delete();
        return back()->with('success','User dihapus');
    }
}
