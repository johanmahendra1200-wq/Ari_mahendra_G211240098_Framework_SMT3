<!DOCTYPE html>
<html>
<head>
    <title>Aplikasi Perpustakaan</title>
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
            padding: 20px;
        }

        .container {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 40px;
            border-bottom: 2px solid #667eea;
            padding-bottom: 20px;
        }

        .header h2 {
            color: #333;
            font-size: 28px;
        }

        .user-info {
            display: flex;
            align-items: center;
            gap: 20px;
        }

        .user-greeting {
            color: #666;
            font-size: 14px;
        }

        .user-greeting strong {
            color: #667eea;
            font-size: 16px;
        }

        .logout-btn {
            background: #dc3545;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            font-weight: 600;
            transition: all 0.3s;
        }

        .logout-btn:hover {
            background: #c82333;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(220, 53, 69, 0.4);
        }

        .menu-section {
            margin-bottom: 30px;
        }

        .menu-section b {
            display: block;
            color: #333;
            font-size: 18px;
            margin-bottom: 15px;
            padding-bottom: 10px;
            border-bottom: 1px solid #ddd;
        }

        .menu-list {
            list-style: none;
            margin-left: 0;
        }

        .menu-list li {
            margin-bottom: 12px;
        }

        .menu-list a {
            display: inline-block;
            padding: 12px 20px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            text-decoration: none;
            border-radius: 5px;
            transition: all 0.3s;
            font-weight: 500;
        }

        .menu-list a:hover {
            transform: translateX(5px);
            box-shadow: 0 5px 15px rgba(102, 126, 234, 0.4);
        }

        .footer {
            margin-top: 40px;
            padding-top: 20px;
            border-top: 1px solid #ddd;
            text-align: center;
            color: #999;
            font-size: 12px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h2>📚 Aplikasi Perpustakaan FTIK USM</h2>
            <div class="user-info">
                <div class="user-greeting">
                    Welcome, <strong>{{ Auth::user()->username }}</strong>!
                </div>
                <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                    @csrf
                    <button type="submit" class="logout-btn">Logout</button>
                </form>
            </div>
        </div>

        <div class="menu-section">
            <b>Pilihan menu :</b>
            <ol class="menu-list">
                <li><a href="{{ url('buku') }}">📖 Kelola data buku</a></li>
                <li><a href="{{ url('anggota') }}">👥 Kelola data anggota</a></li>
                <li><a href="{{ url('pinjam') }}">📝 Kelola Transaksi Pinjam</a></li>
            </ol>
        </div>

        <div class="footer">
            <p>&copy; 2024 Perpustakaan FTIK USM. All rights reserved.</p>
        </div>
    </div>
</body>
</html>
