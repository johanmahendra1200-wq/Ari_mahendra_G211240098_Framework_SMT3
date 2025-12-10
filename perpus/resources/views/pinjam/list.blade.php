<!DOCTYPE html>
<html>
<head>
    <title>Daftar Transaksi Pinjam</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 30px 20px;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
            background: white;
            border-radius: 10px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
            overflow: hidden;
        }
        .header {
            background: linear-gradient(135deg, #ec4899 0%, #9333ea 100%);
            color: white;
            padding: 30px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .header h1 {
            font-size: 28px;
            font-weight: 700;
        }
        .btn-add {
            background: white;
            color: #9333ea;
            padding: 10px 25px;
            border: none;
            border-radius: 25px;
            font-weight: 600;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            transition: all 0.3s;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        }
        .btn-add:hover {
            transform: translateY(-2px);
            box-shadow: 0 6px 20px rgba(0, 0, 0, 0.15);
        }
        .content {
            padding: 30px;
        }
        .guest-notice {
            background: linear-gradient(135deg, #fef3c7 0%, #fde68a 100%);
            border-left: 4px solid #f59e0b;
            color: #92400e;
            padding: 16px;
            border-radius: 6px;
            margin-bottom: 25px;
            font-weight: 500;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        table thead tr {
            background: linear-gradient(135deg, #ec4899 0%, #9333ea 100%);
            color: white;
        }
        table th {
            padding: 15px;
            text-align: left;
            font-weight: 600;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        table td {
            padding: 15px;
            border-bottom: 1px solid #f0f0f0;
            font-size: 14px;
        }
        table tbody tr {
            transition: background 0.3s;
        }
        table tbody tr:hover {
            background: #f9f5ff;
        }
        .action-links {
            display: flex;
            gap: 8px;
        }
        .action-links a {
            padding: 6px 14px;
            border-radius: 5px;
            text-decoration: none;
            font-size: 12px;
            font-weight: 600;
            transition: all 0.3s;
            border: none;
            cursor: pointer;
        }
        .btn-edit {
            background: #ec4899;
            color: white;
        }
        .btn-edit:hover {
            background: #db2777;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(236, 72, 153, 0.4);
        }
        .btn-delete {
            background: #9333ea;
            color: white;
        }
        .btn-delete:hover {
            background: #7e22ce;
            transform: translateY(-2px);
            box-shadow: 0 4px 12px rgba(147, 51, 234, 0.4);
        }
        .pagination {
            display: flex;
            gap: 5px;
            justify-content: center;
            margin-top: 20px;
            flex-wrap: wrap;
        }
        .pagination a, .pagination span {
            padding: 8px 12px;
            border-radius: 5px;
            text-decoration: none;
            border: 1px solid #e5e7eb;
            transition: all 0.3s;
        }
        .pagination a {
            color: #9333ea;
            background: white;
        }
        .pagination a:hover {
            background: #ec4899;
            color: white;
            border-color: #ec4899;
        }
        .pagination span {
            background: linear-gradient(135deg, #ec4899 0%, #9333ea 100%);
            color: white;
            border: none;
            font-weight: 600;
        }
        .no-data {
            text-align: center;
            padding: 40px;
            color: #999;
            font-size: 16px;
        }
        .footer {
            padding: 20px 30px;
            border-top: 1px solid #f0f0f0;
            text-align: center;
        }
        .link-back {
            color: #9333ea;
            text-decoration: none;
            font-weight: 600;
            display: inline-block;
            transition: all 0.3s;
        }
        .link-back:hover {
            color: #ec4899;
            transform: translateX(-5px);
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>📖 Daftar Transaksi Pinjam</h1>
            @if(auth()->user()->username !== 'guest')
                <a href="{{ url('pinjam/add') }}" class="btn-add">+ Tambah Transaksi</a>
            @endif
        </div>

        <div class="content">
            @if(auth()->user()->username === 'guest')
                <div class="guest-notice">
                    <strong>⚠️ Info Akses Guest:</strong> Anda hanya dapat melihat daftar peminjaman. Untuk menambah, mengubah, atau menghapus peminjaman, silakan hubungi admin.
                </div>
            @endif

            @if(isset($query) && count($query))
                <table>
                    <thead>
                        <tr>
                            <th width="10%">ID Pinjaman</th>
                            <th width="8%">NIM</th>
                            <th width="20%">Nama Anggota</th>
                            <th width="20%">Judul Buku</th>
                            <th width="15%">Pengarang</th>
                            <th width="12%">Tgl Pinjam</th>
                            <th width="12%">Tgl Kembali</th>
                            @if(auth()->user()->username !== 'guest')
                                <th width="15%">Aksi</th>
                            @endif
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($query as $row)
                            <tr>
                                <td><strong>{{ $row->ID_Pinjaman }}</strong></td>
                                <td>{{ $row->nim }}</td>
                                <td>{{ $row->nama }}</td>
                                <td>{{ $row->Judul }}</td>
                                <td>{{ $row->Pengarang }}</td>
                                <td>{{ \Carbon\Carbon::parse($row->tgl_pinjam)->format('d/m/Y') }}</td>
                                <td>{{ $row->tgl_kembali ? \Carbon\Carbon::parse($row->tgl_kembali)->format('d/m/Y') : '-' }}</td>
                                @if(auth()->user()->username !== 'guest')
                                    <td class="action-links">
                                        <a href="{{ url('pinjam/edit/'.$row->ID_Pinjaman) }}" class="btn-edit">Edit</a>
                                        <a href="{{ url('pinjam/delete/'.$row->ID_Pinjaman) }}" class="btn-delete" onclick="return confirm('Yakin hapus data ini?')">Hapus</a>
                                    </td>
                                @endif
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                @if(method_exists($query, 'lastPage') && $query->lastPage() > 1)
                    <div class="pagination">
                        @if($query->currentPage() > 1)
                            <a href="{{ $query->previousPageUrl() }}">&laquo; Previous</a>
                        @endif

                        @for($i = 1; $i <= $query->lastPage(); $i++)
                            @if($i == $query->currentPage())
                                <span>{{ $i }}</span>
                            @else
                                <a href="{{ $query->url($i) }}">{{ $i }}</a>
                            @endif
                        @endfor

                        @if($query->hasMorePages())
                            <a href="{{ $query->nextPageUrl() }}">Next &raquo;</a>
                        @endif
                    </div>
                @endif
            @else
                <div class="no-data">📖 Tidak ada data peminjaman.</div>
            @endif
        </div>

        <div class="footer">
            <a href="{{ url('perpus') }}" class="link-back">← Kembali ke Dashboard</a>
        </div>
    </div>
</body>
</html>
