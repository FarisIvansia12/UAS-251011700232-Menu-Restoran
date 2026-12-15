@extends('layouts.admin')

@section('title', 'Data Menu')
@section('heading', 'Data Menu')
@section('subheading', 'Lihat, cari, dan kelola semua menu restoran.')
@section('heading-actions')
    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('admin.menus.pdf') }}" class="btn btn-outline-danger">Unduh laporan PDF</a>
        <a href="{{ route('admin.menus.create') }}" class="btn btn-dark">+ Tambah Menu</a>
    </div>
@endsection

@section('content')
<div class="admin-card">
    <div class="admin-card-header d-flex justify-content-between align-items-center gap-2">
        <div>
            <h2 class="h6 fw-bold mb-1">Daftar menu</h2>
            <span class="small text-muted">{{ $menus->count() }} item menu</span>
        </div>
    </div>
    <div class="admin-card-body">
        <div class="table-responsive">
            <table id="menusTable" class="table admin-table table-hover align-middle w-100">
                <thead>
                    <tr>
                        <th>Gambar</th>
                        <th>Nama menu</th>
                        <th>Kategori</th>
                        <th>Harga</th>
                        <th>Deskripsi</th>
                        <th class="no-sort">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($menus as $menu)
                        <tr>
                            <td>
                                <img class="table-menu-image" src="{{ $menu->photoUrl() }}" alt="{{ $menu->nama_menu }}">
                            </td>
                            <td class="fw-semibold">{{ $menu->nama_menu }}</td>
                            <td><span class="badge text-bg-light border">{{ $menu->kategori }}</span></td>
                            <td class="text-nowrap">Rp{{ number_format((float) $menu->harga, 0, ',', '.') }}</td>
                            <td>{{ \Illuminate\Support\Str::limit($menu->deskripsi ?: '—', 65) }}</td>
                            <td>
                                <div class="d-flex gap-1">
                                    <a class="btn btn-sm btn-outline-secondary" href="{{ route('admin.menus.show', $menu) }}" aria-label="Detail {{ $menu->nama_menu }}">Detail</a>
                                    <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.menus.edit', $menu) }}" aria-label="Edit {{ $menu->nama_menu }}">Edit</a>
                                    <form action="{{ route('admin.menus.destroy', $menu) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus menu {{ addslashes($menu->nama_menu) }}?')">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger" type="submit">Hapus</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    $(function () {
        $('#menusTable').DataTable({
            language: {
                search: 'Cari:',
                lengthMenu: 'Tampilkan _MENU_ data',
                info: 'Menampilkan _START_–_END_ dari _TOTAL_ data',
                infoEmpty: 'Belum ada data',
                zeroRecords: 'Data tidak ditemukan',
                emptyTable: 'Belum ada menu. Tambahkan menu pertama Anda.',
                paginate: { first: 'Awal', last: 'Akhir', next: '›', previous: '‹' }
            },
            columnDefs: [{ targets: 'no-sort', orderable: false }],
            order: [[1, 'asc']]
        });
    });
</script>
@endpush
