<?php

namespace App\Http\Controllers;

use App\Models\Dosen;
use Illuminate\Http\Request;

class DosenController extends Controller
{
    public function index()
    {
        $dosen = Dosen::all();
        return view('dosen.index', compact('dosen'));
    }
    public function create()
    {
        return view('dosen.create');
    }
    public function store(Request $request)
    {
        $request->validate(['nidn' => 'required|unique:dosens',            'nama' => 'required',            'email' => 'required|email|unique:dosens',            'no_hp' => 'required',]);
        Dosen::create($request->all());
        return redirect()->route('dosen.index')->with('success', 'Data Dosen berhasil ditambahkan.');
    }
    public function destroy(Dosen $dosen)
    {
        $dosen->delete();
        return redirect()->route('dosen.index')->with('success', 'Data Dosen berhasil dihapus.');
    }
}
