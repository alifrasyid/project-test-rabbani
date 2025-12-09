<?php

namespace App\Http\Controllers;

use App\Models\Pengguna;
use App\Models\Asset;
use Illuminate\Http\Request;

class PenggunaController extends Controller
{
    public function index()
    {
        $penggunas = Pengguna::with('aset')->get();
        return view('pengguna.index', compact('penggunas'));
    }

    public function create()
    {
        $assets = Asset::all();
        return view('pengguna.create', compact('assets'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required',
            'jabatan' => 'required',
            'aset_id' => 'required',
            'tanggal_penggunaan' => 'required|date',
        ]);

        Pengguna::create($request->all());

        return redirect('/pengguna')->with('success', 'Data pengguna aset berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $penggunas = Pengguna::findOrFail($id);
        $assets = Asset::all();
        return view('pengguna.edit', compact('penggunas', 'assets'));
    }

    public function update(Request $request, $id)
    {
        $penggunas = Pengguna::findOrFail($id);
        $penggunas->update($request->all());

        return redirect('/pengguna')->with('success', 'Data berhasil diperbarui!');
    }

    public function destroy($id)
    {
        Pengguna::destroy($id);
        return redirect('/pengguna')->with('success', 'Data berhasil dihapus!');
    }
}
