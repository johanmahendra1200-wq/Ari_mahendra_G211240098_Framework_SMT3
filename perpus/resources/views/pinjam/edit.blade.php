<!DOCTYPE html>
<html>
<head>
    <title>Edit Peminjaman</title>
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
            max-width: 600px;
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
        }
        .header h1 {
            font-size: 28px;
            font-weight: 700;
        }
        .content {
            padding: 40px;
        }
        .form-group {
            margin-bottom: 25px;
        }
        label {
            display: block;
            margin-bottom: 8px;
            font-weight: 600;
            color: #333;
            font-size: 14px;
        }
        input[type="date"], select {
            width: 100%;
            padding: 12px;
            border: 2px solid #e5e7eb;
            border-radius: 6px;
            font-size: 14px;
            transition: all 0.3s;
            font-family: inherit;
        }
        input[type="date"]:focus, select:focus {
            outline: none;
            border-color: #ec4899;
            box-shadow: 0 0 0 3px rgba(236, 72, 153, 0.1);
        }
        .button-group {
            margin-top: 40px;
            display: flex;
            gap: 15px;
        }
        button {
            flex: 1;
            padding: 12px 20px;
            border: none;
            border-radius: 6px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
        }
        .btn-simpan {
            background: linear-gradient(135deg, #ec4899 0%, #f472b6 100%);
            color: white;
        }
        .btn-simpan:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(236, 72, 153, 0.3);
        }
        .btn-batal {
            background: linear-gradient(135deg, #9333ea 0%, #a855f7 100%);
            color: white;
        }
        .btn-batal:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(147, 51, 234, 0.3);
        }
        .alert {
            padding: 15px;
            margin-bottom: 20px;
            border-radius: 6px;
            border-left: 4px solid #ef4444;
        }
        .alert-error {
            background: #fee2e2;
            color: #7f1d1d;
        }
        .footer {
            padding: 20px 40px;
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
            <h1>✏️ Edit Peminjaman</h1>
        </div>

        <div class="content">
            @if ($message = Session::get('error'))
                <div class="alert alert-error">
                    <strong>Error:</strong> {{ $message }}
                </div>
            @endif

            <form action="{{ url('pinjam/save') }}" method="post" accept-charset="utf-8">
                @csrf
                <input type="hidden" name="id" value="{{ $query->ID_Pinjaman ?? '' }}" />
                <input type="hidden" name="is_update" value="{{ $is_update }}" />
                
                <div class="form-group">
                    <label for="anggota">Anggota</label>
                    <select id="anggota" name="ID_Anggota" required>
                        @foreach($optAnggota as $id => $label)
                            <option value="{{ $id }}" @if(($query->ID_Anggota ?? '') == $id) selected @endif>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="buku">Buku</label>
                    <select id="buku" name="ID_Buku" required>
                        @foreach($optBuku as $id => $label)
                            <option value="{{ $id }}" @if(($query->ID_Buku ?? '') == $id) selected @endif>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label for="tgl_pinjam">Tanggal Pinjam</label>
                    <input type="date" id="tgl_pinjam" name="tgl_pinjam" value="{{ $query->tgl_pinjam ?? '' }}" required />
                </div>

                <div class="form-group">
                    <label for="tgl_kembali">Tanggal Kembali</label>
                    <input type="date" id="tgl_kembali" name="tgl_kembali" value="{{ $query->tgl_kembali ?? '' }}" required />
                </div>

                <div class="button-group">
                    <button type="submit" class="btn-simpan">💾 Simpan</button>
                    <button type="button" class="btn-batal" onclick="window.location.href='{{ url('pinjam') }}'">✕ Batal</button>
                </div>
            </form>
        </div>

        <div class="footer">
            <a href="{{ url('pinjam') }}" class="link-back">← Kembali ke Daftar Peminjaman</a>
        </div>
    </div>
</body>
</html>
