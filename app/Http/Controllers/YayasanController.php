<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Yayasan;

class YayasanController extends Controller
{
    public function index()
    {
        $data = Yayasan::all();
        return view('yayasan.index', compact('data'));
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'yayasan' => 'required|string|max:255',
            'alamat' => 'required|string|max:255',
        ]);

        if ($validatedData['yayasan'] === '' || $validatedData['alamat'] === '') {
            return back()->withErrors([
                'yayasan' => 'Nama yayasan atau alamat tidak boleh kosong.',
            ])->withInput();
        }

        Yayasan::create($validatedData);

        return redirect()->route('yayasan.index')->with('success', 'Yayasan berhasil ditambahkan!');
    }

    public function update(Request $request, $id)
    {
        $validatedData = $request->validate([
            'yayasan' => 'required|string|max:255',
            'alamat' => 'required|string|max:255',
        ]);

        $yayasan = Yayasan::findOrFail($id);
        $yayasan->update($validatedData);

        return redirect()->route('yayasan.index')->with('success', 'Yayasan berhasil diperbarui!');
    }

    public function destroy($id)
    {
        $yayasan = Yayasan::findOrFail($id);
        $yayasan->delete();

        return redirect()->route('yayasan.index')->with('success', 'Yayasan berhasil dihapus!');
    }
}