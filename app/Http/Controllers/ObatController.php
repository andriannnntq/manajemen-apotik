<?php

namespace App\Http\Controllers;

use App\Models\Obat;
use App\Traits\LogsActivity;
use Illuminate\Http\Request;

class ObatController extends Controller
{
    use LogsActivity;

    public function index()
    {
        $obat = Obat::paginate(15);
        return view('admin.obat.index', compact('obat'));
    }

    public function indexKasir()
    {
        $obat = Obat::where('stok', '>', 0)->paginate(15);
        return view('kasir.obat.index', compact('obat'));
    }

    public function create()
    {
        return view('admin.obat.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode' => 'required|unique:obat',
            'nama' => 'required|string',
            'kategori' => 'nullable|string',
            'satuan' => 'required|string',
            'harga_beli' => 'required|numeric|min:0',
            'harga_jual' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
            'min_stok' => 'required|integer|min:0',
            'expiry_date' => 'nullable|date',
            'keterangan' => 'nullable|string',
        ]);

        Obat::create($validated);
        $this->logActivity('CREATE_OBAT', 'Menambah obat: ' . $validated['nama']);

        return redirect()->route('admin.obat.index')->with('success', 'Obat berhasil ditambahkan');
    }

    public function show(Obat $obat)
    {
        return view('admin.obat.show', compact('obat'));
    }

    public function edit(Obat $obat)
    {
        return view('admin.obat.edit', compact('obat'));
    }

    public function update(Request $request, Obat $obat)
    {
        $validated = $request->validate([
            'kode' => 'required|unique:obat,kode,' . $obat->id,
            'nama' => 'required|string',
            'kategori' => 'nullable|string',
            'satuan' => 'required|string',
            'harga_beli' => 'required|numeric|min:0',
            'harga_jual' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
            'min_stok' => 'required|integer|min:0',
            'expiry_date' => 'nullable|date',
            'keterangan' => 'nullable|string',
        ]);

        $obat->update($validated);
        $this->logActivity('UPDATE_OBAT', 'Mengubah obat: ' . $validated['nama']);

        return redirect()->route('admin.obat.index')->with('success', 'Obat berhasil diubah');
    }

    public function destroy(Obat $obat)
    {
        $nama = $obat->nama;
        $obat->delete();
        $this->logActivity('DELETE_OBAT', 'Menghapus obat: ' . $nama);

        return redirect()->route('admin.obat.index')->with('success', 'Obat berhasil dihapus');
    }
}
