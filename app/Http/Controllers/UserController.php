<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        $pengguna = User::all();
        return view('pengguna.index', compact('pengguna'));
    }
    public function create()
    {
        return view('pengguna.create');
    }
    public function store(Request $request)
    {
        $request->validate(['name' => 'required',            'email' => 'required|email|unique:users',            'password' => 'required|min:6',]);
        User::create(['name' => $request->name,            'email' => $request->email,            'password' => Hash::make($request->password),]);
        return redirect()->route('pengguna.index')->with('success', 'Pengguna berhasil ditambahkan.');
    }
    public function destroy(User $pengguna)
    {
        $pengguna->delete();
        return redirect()->route('pengguna.index')->with('success', 'Pengguna berhasil dihapus.');
    }
}
