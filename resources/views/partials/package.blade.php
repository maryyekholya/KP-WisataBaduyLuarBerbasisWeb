<div class="bg-white rounded-2xl shadow-md p-5 mb-6">
    <div class="flex justify-between items-center mb-3">
        <h3 class="text-xl font-bold"><i class="fas fa-cubes text-emerald-600 mr-2"></i>Manajemen Paket Wisata</h3>
        <button class="text-xs bg-emerald-100 px-3 py-1 rounded-full text-emerald-700" onclick="alert('Form tambah paket')"><i class="fas fa-plus"></i> Tambah Paket</button>
    </div>
    <div class="table-wrapper">
        <table class="dashboard-table">
            <thead><tr><th>ID</th><th>Nama Paket</th><th>Deskripsi</th><th>Harga</th><th>Durasi</th><th>Aksi</th></tr></thead>
            <tbody>
                @foreach($packages as $pkg)
                <tr>
                    <td>{{ $pkg->id }}</td>
                    <td>{{ $pkg->name }}</td>
                    <td>{{ $pkg->description }}</td>
                    <td>Rp {{ number_format($pkg->price,0,',','.') }}</td>
                    <td>{{ $pkg->duration }}</td>
                    <td>
                        <button class="action-btn btn-edit" onclick="alert('Edit paket')"><i class="fas fa-edit"></i> Edit</button>
                        <button class="action-btn btn-delete" onclick="alert('Hapus paket')"><i class="fas fa-trash-alt"></i> Hapus</button>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>