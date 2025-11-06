<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Dosen;

class DosenController extends Controller
{
    // Menampilkan halaman utama dengan daftar dosen dan form
    public function index()
    {
        $dosen = Dosen::all();
        return view('dosen', compact('dosen'));
    }

    // Simpan data dosen baru
    public function store(Request $request)
    {
        $request->validate([
            'nidn'       => 'required|unique:dosen,nidn|max:16',
            'nama_dosen' => 'required|max:100',
            'tmp_lahir'  => 'required|max:200',
            'tgl_lahir'  => 'required|date',
        ]);

        Dosen::create([
            'nidn'       => $request->nidn,
            'nama_dosen' => $request->nama_dosen,
            'tmp_lahir'  => $request->tmp_lahir,
            'tgl_lahir'  => $request->tgl_lahir,
        ]);

        return redirect()->route('dosen.index')->with('success', 'Data dosen berhasil ditambahkan!');
    }

    // Tampilkan halaman edit (menggunakan halaman yang sama)
    public function edit($id)
    {
        $dosenEdit = Dosen::findOrFail($id);
        $dosen = Dosen::all();
        return view('dosen', compact('dosen', 'dosenEdit'));
    }

    // Update data dosen
    public function update(Request $request, $id)
    {
        $request->validate([
            'nidn'       => "required|max:16|unique:dosen,nidn,$id",
            'nama_dosen' => 'required|max:100',
            'tmp_lahir'  => 'required|max:200',
            'tgl_lahir'  => 'required|date',
        ]);

        $dosen = Dosen::findOrFail($id);
        $dosen->update([
            'nidn'       => $request->nidn,
            'nama_dosen' => $request->nama_dosen,
            'tmp_lahir'  => $request->tmp_lahir,
            'tgl_lahir'  => $request->tgl_lahir,
        ]);

        return redirect()->route('dosen.index')->with('success', 'Data dosen berhasil diperbarui!');
    }

    // Hapus data dosen
    public function delete($id)
    {
        $dosen = Dosen::findOrFail($id);
        $dosen->delete();

        return redirect()->route('dosen.index')->with('success', 'Data dosen berhasil dihapus!');
    }
}