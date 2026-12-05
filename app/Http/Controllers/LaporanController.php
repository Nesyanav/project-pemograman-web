<?php

namespace App\Http\Controllers;

use App\Models\Laporan;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index()
    {
        $laporan = Laporan::all();
        return view('laporan.index', compact('laporan'));
    }
    public function create()
    {
        return view('laporan.create');
    }
    public function store(Request $request)
    {
        $request->validate(['judul' => 'required',            'kategori' => 'required',            'tanggal' => 'required|date',            'status' => 'required',]);
        Laporan::create($request->all());
        return redirect()->route('laporan.index')->with('success', 'Laporan berhasil ditambahkan.');
    }
    public function destroy(Laporan $laporan)
    {
        $laporan->delete();
        return redirect()->route('laporan.index')->with('success', 'Laporan berhasil dihapus.');
    }
}
