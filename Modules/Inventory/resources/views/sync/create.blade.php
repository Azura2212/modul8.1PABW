<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Tambah Barang Baru') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    
                    {{-- Perhatikan: Action ke route STORE, method POST biasa --}}
                    <form action="{{ route('inventory.sync.store') }}" method="POST">
                        @csrf
                        
                        <div class="mb-3">
                            <label>Kode Barang</label><br>
                            <input type="text" name="kode_barang" required style="border: 1px solid #ccc; padding: 5px; width: 100%;">
                        </div>
                        <div class="mb-3">
                            <label>Nama Barang</label><br>
                            <input type="text" name="nama_barang" required style="border: 1px solid #ccc; padding: 5px; width: 100%;">
                        </div>
                        <div class="mb-3">
                            <label>Stok</label><br>
                            <input type="number" name="stok" required style="border: 1px solid #ccc; padding: 5px; width: 100%;">
                        </div>
                        <div class="mb-3">
                            <label>Harga</label><br>
                            <input type="number" name="harga" required style="border: 1px solid #ccc; padding: 5px; width: 100%;">
                        </div>
                        <div class="mb-3">
                            <label>Deskripsi</label><br>
                            <textarea name="deskripsi" style="border: 1px solid #ccc; padding: 5px; width: 100%;"></textarea>
                        </div>
                        <br>
                        <button type="submit" style="background-color: blue; color: white; padding: 8px 15px; border: none; cursor: pointer;">Simpan</button>
                        <a href="{{ route('inventory.sync.index') }}" style="margin-left: 10px;">Kembali</a>
                    </form>

                </div>
            </div>
        </div>
    </div>
</x-app-layout>