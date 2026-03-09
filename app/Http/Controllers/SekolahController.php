<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Sekolah;
use App\Models\Yayasan;

class SekolahController extends Controller
{
    public function index()
    {
        $data = Sekolah::all();
        $listYayasan = Yayasan::all();
        return view('sekolah.index', compact('data', 'listYayasan'));
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'id_yayasan' => 'required|integer',
            'sekolah' => 'required|string|max:255',
            'alamat' => 'required|string|max:255',
        ]);

        Sekolah::create($validatedData);

        return redirect()->route('sekolah.index')->with('success', 'Sekolah berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $validatedData = $request->validate([
            'id_yayasan' => 'required|integer',
            'sekolah' => 'required|string|max:255',
            'alamat' => 'required|string|max:255',
        ]);

        $sekolah = Sekolah::findOrFail($id);
        $sekolah->update($validatedData);

        return redirect()->route('sekolah.index')->with('success', 'Sekolah berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $sekolah = Sekolah::findOrFail($id);
        $sekolah->delete();

        return redirect()->route('sekolah.index')->with('success', 'Sekolah berhasil dihapus!');
    }
}