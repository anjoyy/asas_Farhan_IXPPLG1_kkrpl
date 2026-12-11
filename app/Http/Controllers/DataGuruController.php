<?php

namespace App\Http\Controllers;

use App\Models\DataGuru;
use App\Models\Mapel;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class DataGuruController extends Controller
{
    // Menampilkan semua data guru
    public function index()
    {
        $dataGuru = DataGuru::with('mapel')->get();

        return view('portofolio.data-guru', compact('dataGuru'));
    }

    // Menampilkan form tambah
    public function create()
    {
        $mapel = Mapel::all();

        return view('portofolio.tambah-guru', compact('mapel'));
    }

    // Menyimpan data guru
    public function store(Request $request)
    {
        $request->validate([
            'nip' => 'nullable|string|max:255',
            'nama_guru' => 'required|string|max:255',
            'id_mapel' => 'required|exists:tbl_mapel,id_mapel',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = $request->only([
            'nip',
            'nama_guru',
            'id_mapel',
        ]);

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')
                ->store('foto-guru', 'public');
        }

        DataGuru::create($data);

        return redirect()->route('data-guru')
            ->with('success', 'Data guru berhasil ditambahkan!');
    }

    // Menampilkan form edit
    public function edit($id_guru)
    {
        $guru = DataGuru::findOrFail($id_guru);
        $mapel = Mapel::all();

        return view('portofolio.edit-guru', compact('guru', 'mapel'));
    }

    // Memperbarui data guru
    public function update(Request $request, $id_guru)
    {
        $guru = DataGuru::findOrFail($id_guru);

        $request->validate([
            'nip' => 'nullable|string|max:255',
            'nama_guru' => 'required|string|max:255',
            'id_mapel' => 'required|exists:tbl_mapel,id_mapel',
            'foto' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $data = $request->only([
            'nip',
            'nama_guru',
            'id_mapel',
        ]);

        if ($request->hasFile('foto')) {

            if ($guru->foto) {
                Storage::disk('public')->delete($guru->foto);
            }

            $data['foto'] = $request->file('foto')
                ->store('foto-guru', 'public');
        }

        $guru->update($data);

        return redirect()->route('data-guru')
            ->with('success', 'Data guru berhasil diperbarui!');
    }

    // Menghapus data guru
    public function destroy($id_guru)
    {
        $guru = DataGuru::findOrFail($id_guru);

        if ($guru->foto) {
            Storage::disk('public')->delete($guru->foto);
        }

        $guru->delete();

        return redirect()->route('data-guru')
            ->with('success', 'Data guru berhasil dihapus!');
    }
}
