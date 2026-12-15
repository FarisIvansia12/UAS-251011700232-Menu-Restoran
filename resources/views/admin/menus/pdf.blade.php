<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Laporan Menu Restoran</title>
    <style>
        body { color: #29231f; font-family: DejaVu Sans, sans-serif; font-size: 11px; }
        h1 { margin: 0 0 5px; font-size: 21px; }
        .muted { color: #756b63; }
        table { width: 100%; margin-top: 20px; border-collapse: collapse; }
        th, td { padding: 8px; border: 1px solid #ded4c7; text-align: left; vertical-align: top; }
        th { background: #f0e2d8; }
        .price { text-align: right; white-space: nowrap; }
    </style>
</head>
<body>
    <h1>Laporan Data Menu Restoran</h1>
    <div class="muted">Dicetak {{ now()->format('d M Y H:i') }} · Total {{ $menus->count() }} menu</div>
    <table>
        <thead>
            <tr>
                <th style="width: 5%">No.</th>
                <th style="width: 23%">Nama Menu</th>
                <th style="width: 13%">Kategori</th>
                <th style="width: 15%">Harga</th>
                <th>Deskripsi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($menus as $index => $menu)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $menu->nama_menu }}</td>
                    <td>{{ $menu->kategori }}</td>
                    <td class="price">Rp{{ number_format((float) $menu->harga, 0, ',', '.') }}</td>
                    <td>{{ $menu->deskripsi ?: '—' }}</td>
                </tr>
            @empty
                <tr><td colspan="5" style="text-align: center">Belum ada data menu.</td></tr>
            @endforelse
        </tbody>
    </table>
</body>
</html>
