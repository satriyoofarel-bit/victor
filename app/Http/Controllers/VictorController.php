<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use App\Models\victor;
use Illuminate\View\View;

class VictorController extends Controller
{
    public function index(): View
    {
        $victors = victor::latest()->paginate(5);
        return view('victor.index', compact('victors'));
    }

    public function create(): View
    {
        return view('victor.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'gambar'      => 'required|image|mimes:jpeg,jpg,png|max:2048',
            'nama'        => 'required|min:5',
            'deskripsi'   => 'required|min:10',
            'harga'       => 'required|numeric',
            'stok'        => 'required|numeric'
        ]);

        $gambar = $request->file('gambar');
        $gambar->storeAs('victor', $gambar->hashName());

        victor::create([
            'gambar'      => $gambar->hashName(),
            'nama'        => $request->nama,
            'deskripsi'   => $request->deskripsi,
            'harga'       => $request->harga,
            'stok'        => $request->stok
        ]);

        //redirect to index
        return redirect()->route('victor.index')->with(['success' => 'Data Berhasil Disimpan!']);
    }

    public function show(victor $victor): View
    {
        return view('victor.show', compact('victor'));
    }

    public function edit(victor $victor): View
    {
        return view('victor.edit', compact('victor'));
    }

    public function update(Request $request, victor $victor): RedirectResponse
    {
        $request->validate([
            'gambar'      => 'nullable|image|mimes:jpeg,jpg,png|max:2048',
            'nama'        => 'required|min:5',
            'deskripsi'   => 'required|min:10',
            'harga'       => 'required|numeric',
            'stok'        => 'required|numeric'
        ]);

        $data = [
            'nama'        => $request->nama,
            'deskripsi'   => $request->deskripsi,
            'harga'       => $request->harga,
            'stok'        => $request->stok
        ];

        if ($request->hasFile('gambar')) {
            $gambar = $request->file('gambar');
            $gambar->storeAs('victor', $gambar->hashName());
            $data['gambar'] = $gambar->hashName();
        }

        $victor->update($data);

        return redirect()->route('victor.index')->with(['success' => 'Data Berhasil Diupdate!']);
    }

    public function destroy(victor $victor): RedirectResponse
    {
        $victor->delete();
        return redirect()->route('victor.index')->with(['success' => 'Data Berhasil Dihapus!']);
    }
}
