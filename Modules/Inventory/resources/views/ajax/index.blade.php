<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Data Barang (AJAX / Tanpa Refresh)') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">

                    {{-- Tombol Tambah --}}
                    <button type="button" class="btn btn-primary mb-3" id="btnTambah" 
                        style="background-color: blue; color: white; padding: 8px 15px; border-radius: 5px; cursor: pointer;">
                        + Tambah Barang
                    </button>

                    {{-- Tabel --}}
                    <div class="table-responsive" style="margin-top: 20px;">
                        <table class="table table-bordered" style="width: 100%; border-collapse: collapse; border: 1px solid #ddd;">
                            <thead style="background-color: #f3f4f6;">
                                <tr>
                                    <th style="padding: 10px; border: 1px solid #ddd;">No</th>
                                    <th style="padding: 10px; border: 1px solid #ddd;">Kode</th>
                                    <th style="padding: 10px; border: 1px solid #ddd;">Nama Barang</th>
                                    <th style="padding: 10px; border: 1px solid #ddd;">Stok</th>
                                    <th style="padding: 10px; border: 1px solid #ddd;">Harga</th>
                                    <th style="padding: 10px; border: 1px solid #ddd;">Deskripsi</th>
                                    <th style="padding: 10px; border: 1px solid #ddd;">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="table-body">
                                </tbody>
                        </table>
                    </div>

                </div>
            </div>
        </div>
    </div>

    {{-- MODAL FORM (Bootstrap Modal Manual) --}}
    <div id="modalBarang" style="display:none; position:fixed; z-index:1000; left:0; top:0; width:100%; height:100%; overflow:auto; background-color:rgba(0,0,0,0.4);">
        <div style="background-color:#fefefe; margin:10% auto; padding:20px; border:1px solid #888; width:50%; border-radius:8px;">
            <h3 id="modalLabel" style="font-weight:bold; margin-bottom:15px;">Form Barang</h3>
            
            <form id="formBarang">
                @csrf
                <input type="hidden" name="id" id="id">
                
                <div style="margin-bottom:10px;">
                    <label>Kode Barang</label><br>
                    <input type="text" id="kode_barang" name="kode_barang" required style="width:100%; padding:5px; border:1px solid #ccc;">
                </div>
                
                <div style="margin-bottom:10px;">
                    <label>Nama Barang</label><br>
                    <input type="text" id="nama_barang" name="nama_barang" required style="width:100%; padding:5px; border:1px solid #ccc;">
                </div>

                <div style="margin-bottom:10px;">
                    <label>Stok</label><br>
                    <input type="number" id="stok" name="stok" required style="width:100%; padding:5px; border:1px solid #ccc;">
                </div>

                <div style="margin-bottom:10px;">
                    <label>Harga</label><br>
                    <input type="number" id="harga" name="harga" required style="width:100%; padding:5px; border:1px solid #ccc;">
                </div>

                <div style="margin-bottom:10px;">
                    <label>Deskripsi</label><br>
                    <textarea id="deskripsi" name="deskripsi" style="width:100%; padding:5px; border:1px solid #ccc;"></textarea>
                </div>

                <div style="text-align:right; margin-top:20px;">
                    <button type="button" id="btnTutup" style="background-color:#ccc; padding:8px 15px; border:none; cursor:pointer; margin-right:5px;">Batal</button>
                    <button type="submit" id="btnSimpan" style="background-color:blue; color:white; padding:8px 15px; border:none; cursor:pointer;">Simpan</button>
                </div>
            </form>
        </div>
    </div>

    {{-- JAVASCRIPT & JQUERY --}}
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            // Setup CSRF Token agar Laravel mau menerima request kita
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            // 1. Load Data saat halaman pertama kali dibuka
            loadData();

            function loadData() {
                $.ajax({
                    url: "{{ route('inventory.ajax.data') }}", // Panggil route getData
                    type: "GET",
                    dataType: "json",
                    success: function(response) {
                        let html = '';
                        if(response.length > 0) {
                            $.each(response, function(i, item) {
                                html += `
                                    <tr>
                                        <td style="padding:10px; border:1px solid #ddd;">${i + 1}</td>
                                        <td style="padding:10px; border:1px solid #ddd;">${item.kode_barang}</td>
                                        <td style="padding:10px; border:1px solid #ddd;">${item.nama_barang}</td>
                                        <td style="padding:10px; border:1px solid #ddd;">${item.stok}</td>
                                        <td style="padding:10px; border:1px solid #ddd;">Rp ${parseInt(item.harga).toLocaleString('id-ID')}</td>
                                        <td style="padding:10px; border:1px solid #ddd;">${item.deskripsi || '-'}</td>
                                        <td style="padding:10px; border:1px solid #ddd; text-align:center;">
                                            <button class="btn-edit" data-id="${item.id}" style="color:white; background:orange; border:none; padding:5px 10px; cursor:pointer; margin-right:5px;">Edit</button>
                                            <button class="btn-delete" data-id="${item.id}" style="color:white; background:red; border:none; padding:5px 10px; cursor:pointer;">Hapus</button>
                                        </td>
                                    </tr>
                                `;
                            });
                        } else {
                            html = '<tr><td colspan="7" style="text-align:center; padding:20px;">Belum ada data</td></tr>';
                        }
                        $('#table-body').html(html);
                    },
                    error: function(xhr) {
                        console.log("Error loading data:", xhr.responseText);
                    }
                });
            }

            // 2. Fungsi Buka & Tutup Modal (Pop-up)
            $('#btnTambah').click(function() {
                $('#formBarang')[0].reset(); // Kosongkan form
                $('#id').val(''); // Pastikan ID kosong (tanda buat baru)
                $('#modalLabel').text('Tambah Barang');
                $('#modalBarang').show(); // Tampilkan modal
            });

            $('#btnTutup').click(function() {
                $('#modalBarang').hide(); // Sembunyikan modal
            });

            // 3. Simpan Data (Create atau Update)
            $('#btnSimpan').click(function(e) {
                e.preventDefault(); // Mencegah reload halaman
                
                let formData = $('#formBarang').serialize(); // Ambil semua data form

                $.ajax({
                    url: "{{ route('inventory.ajax.store') }}",
                    type: "POST",
                    data: formData,
                    success: function(response) {
                        $('#modalBarang').hide(); // Tutup modal
                        loadData(); // Refresh tabel otomatis!
                        alert('Berhasil: ' + response.success);
                    },
                    error: function(xhr) {
                        alert('Gagal menyimpan! Periksa inputan.');
                        console.log(xhr.responseText);
                    }
                });
            });

            // 4. Edit Data (Ambil data dulu, baru tampilkan di modal)
            $(document).on('click', '.btn-edit', function() {
                let id = $(this).data('id');
                $.get("{{ url('inventory/ajax') }}/" + id + "/edit", function(data) {
                    $('#modalLabel').text('Edit Barang');
                    $('#id').val(data.id);
                    $('#kode_barang').val(data.kode_barang);
                    $('#nama_barang').val(data.nama_barang);
                    $('#stok').val(data.stok);
                    $('#harga').val(data.harga);
                    $('#deskripsi').val(data.deskripsi);
                    $('#modalBarang').show(); // Tampilkan modal berisi data
                });
            });

            // 5. Hapus Data
            $(document).on('click', '.btn-delete', function() {
                let id = $(this).data('id');
                if(confirm("Yakin ingin menghapus data ini?")) {
                    $.ajax({
                        type: "DELETE",
                        url: "{{ url('inventory/ajax') }}/" + id,
                        success: function(response) {
                            loadData(); // Refresh tabel
                            alert('Data berhasil dihapus');
                        },
                        error: function(xhr) {
                             console.log(xhr.responseText);
                        }
                    });
                }
            });
        });
    </script>
</x-app-layout>