<?php

namespace App\Http\Controllers\admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use App\Models\User;

class UserController extends Controller
{
    public function index()
    {
        $users = User::all();
        return view('admin.user', compact('users'));    
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
        'username' => 'required|string|max:255|unique:users,username',
        'password' => 'required|string|min:8|confirmed',
        'nama'     => 'required|string|max:255',
        'role'     => 'required|in:2,3',
        ]);

        $validatedData['password'] = Hash::make($request->password);
        User::create($validatedData);
        return redirect()->route('user.index')->with('success', 'User berhasil ditambahkan.');
        if ($request->role == 1) {
        return redirect()->back()->with('error', 'Anda tidak diizinkan membuat akun Admin.');
    }
    }   

    public function update(Request $request, User $user)
    {
        $rules = [
            'username' => 'required|string|max:255|unique:users,username,' . $user->id,
            'nama'     => 'required|string|max:255',
            'role'     => 'required|in:2,3', 
        ];

        if ($request->filled('password')) {
            $rules['password'] = 'required|string|min:8';
        }

        $validatedData = $request->validate($rules);

        $user->nama = $request->nama;
        $user->username = $request->username;
        $user->role = $request->role;
        if ($request->filled('password')) {
            $user->password = Hash::make($request->password);
        }

        $user->save();

        return redirect()->route('user.index')->with('success', 'Data user berhasil diperbarui.');
    }

    public function destroy(User $user)
    {
        $user->delete();
        return redirect()->route('user.index')->with('success', 'User berhasil dihapus.');
    }
}
