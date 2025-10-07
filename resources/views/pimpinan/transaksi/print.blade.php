<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name') }} - Transaksi</title>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,600,700,300italic,400italic,600italic">
    <style>
    body {
        margin: 10mm;
        font-family: Arial, sans-serif;
    }

    @media print {
        .no-print {
            display: none;
        }
    }

    .header-container {
        display: flex;
        align-items: center;
        margin-bottom: 5px; /* Kurangi margin agar lebih dekat */
        page-break-after: avoid; /* Hindari pemisahan header */
    }

    .header-logo {
        height: 100px;
    }

    .header-text {
        text-align: center;
        width: 100%;
    }

    hr {
        margin-top: 5px; /* Kurangi margin agar dekat dengan tabel */
    }

    table {
        width: 100%;
        border-collapse: collapse;
        margin-top: 5px; /* Kurangi jarak tabel */
        page-break-before: avoid; /* Hindari tabel muncul di halaman baru */
        page-break-inside: auto; /* Biarkan tabel terbagi jika terlalu panjang */
    }

    th, td {
        border: 1px solid black;
        padding: 8px;
        text-align: left;
        font-size: 12px;
    }

    @media print and (orientation: portrait) {
        th, td {
            font-size: 10px;
            padding: 5px;
        }
    }

    .signature {
        margin-top: 30px;
        text-align: right;
        page-break-inside: avoid; /* Hindari tanda tangan terpotong */
    }

    @media print {
        .header-container, table, .signature {
            page-break-after: avoid; /* Hindari elemen terpisah */
        }
    }
</style>
</head>
<body>
    <div class="print-container">
        <!-- Header Section -->
        <div class="header-container">
            <div>
                <img src="{{ asset('theme/images/logo.png') }}" alt="Logo" class="header-logo">
            </div>
            <div class="header-text">
                <h2><b>Distributor Pangan Kab. Kudus</b></h2>
                <p>Alamat: Jl. Hos Cokroaminoto No.248, Mlati Norowito, Kec. Kota Kudus, Kabupaten Kudus, Jawa Tengah<br>
                   No. Telp: 0820-6107-0016
                </p>
            </div>
        </div>
    <hr style="border: 2px solid black;">

    <!-- Content Section -->
    <h3 style="text-align: center;">HISTORY TRANSAKSI</h3>
        <table class="table table-striped table-bordered" id="dataTable">
			<thead>
                <tr>
                    <th>No</th>
                    <th>Nama Petugas</th>
                    <th>Nama Produk</th>
                    <th>Tanggal Masuk</th>
                    <th>Jumlah Masuk</th>
                    <th>Tanggal Keluar</th>
                    <th>Jumlah Keluar</th>
                </tr>
            </thead>
            <tbody>
            @php $no = 1; @endphp
                {{-- Barang Masuk --}}
                @foreach ($barangMasuk as $val)
                <tr>
                    <td>{{ $no++ }}</td>
                    <td>{{ $val->user->name ?? '-' }}</td>
                    <td>{{ $val->produk->nama_produk ?? '-' }}</td>
                    <td>{{ $val->tanggal_masuk }}</td>
                    <td>{{ $val->jumlah_masuk }}</td>
                    <td>-</td>
                    <td>-</td>
                </tr>
                @endforeach
                {{-- Barang Keluar --}}
                @foreach ($barangKeluar as $val)
                <tr>
                    <td>{{ $no++ }}</td>
                    <td>{{ $val->user->name ?? '-' }}</td>
                    <td>{{ $val->produk->nama_produk ?? '-' }}</td>
                    <td>-</td>
                    <td>-</td>
                    <td>{{ $val->tanggal_keluar }}</td>
                    <td>{{ $val->jumlah_keluar }}</td>
                </tr>
                @endforeach
            </tbody>
		</table>
    </div>
    
    <!-- Signature Section -->
    <div class="signature">
        <p>Kudus, <?= date('d F Y'); ?></p>
        <p><b>Pimpinan Warehouse</b></p>
        <br><br><br>
        <div>
            <p><b><u>{{ auth()->user()->name }}</u></b></p>
        </div>
    </div>
    
    <script>
        window.print();
    </script>
</body>
</html>
