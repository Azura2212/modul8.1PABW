<?php

namespace Modules\Inventory\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Modules\Inventory\Models\Barang; // Panggil Model Barang
use Illuminate\Support\Facades\Validator;

class BarangAjaxController extends Controller
{
    // 1. Tampilkan Halaman Utama
    public function index()
    {
        return view('inventory::ajax.index');
    }

    // 2. Ambil Data (JSON) untuk Tabel
    public function getData()
    {
        $barangs = Barang::latest()->get();
        return response()->json($barangs);
    }

    // 3. Simpan / Update Data (JSON)
    public function store(Request $request)
    {
        // Validasi
        $validator = Validator::make($request->all(), [
            'kode_barang' => 'required',
            'nama_barang' => 'required',
            'stok'        => 'required|integer',
            'harga'       => 'required|numeric',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        // Pakai updateOrCreate: Jika ID ada = Update, Jika ID kosong = Create
        Barang::updateOrCreate(
            ['id' => $request->id],
            [
                'kode_barang' => $request->kode_barang,
                'nama_barang' => $request->nama_barang,
                'stok'        => $request->stok,
                'harga'       => $request->harga,
                'deskripsi'   => $request->deskripsi
            ]
        );

        return response()->json(['success' => 'Data berhasil disimpan.']);
    }

    // 4. Ambil 1 Data untuk Edit (JSON)
    public function edit($id)
    {
        $barang = Barang::find($id);
        return response()->json($barang);
    }

    // 5. Hapus Data (JSON)
    public function destroy($id)
    {
        Barang::find($id)->delete();
        return response()->json(['success' => 'Data berhasil dihapus.']);
    }
}