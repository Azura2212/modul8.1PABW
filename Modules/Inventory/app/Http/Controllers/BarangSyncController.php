<?php

namespace Modules\Inventory\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Inventory\Models\Barang; 

class BarangSyncController extends Controller
{
    public function index()
    {
        $data = Barang::latest()->get();
        return view('inventory::sync.index', compact('data'));
    }

    public function create()
    {
        return view('inventory::sync.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_barang' => 'required|unique:barangs',
            'nama_barang' => 'required',
            'stok'        => 'required|integer',
            'harga'       => 'required|numeric',
            'deskripsi'   => 'nullable'
        ]);

        Barang::create($request->all());

        return redirect()->route('inventory.sync.index')
                         ->with('success', 'Data berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $barang = Barang::findOrFail($id);
        return view('inventory::sync.edit', compact('barang'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'kode_barang' => 'required', 
            'nama_barang' => 'required',
            'stok'        => 'required|integer',
            'harga'       => 'required|numeric',
            'deskripsi'   => 'nullable'
        ]);

        $barang = Barang::findOrFail($id);
        $barang->update($request->all());

        return redirect()->route('inventory.sync.index')
                         ->with('success', 'Data berhasil diupdate.');
    }

    public function destroy($id)
    {
        $barang = Barang::findOrFail($id);
        $barang->delete();

        return redirect()->route('inventory.sync.index')
                         ->with('success', 'Data berhasil dihapus.');
    }
}