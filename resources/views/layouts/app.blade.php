<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sistem Mahasiswa')</title>
    @stack('styles')
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 30px;
            padding: 0;
        }
        nav a {
            margin-right: 14px;
            text-decoration: none;
            color: #333;
        }
        nav a:hover {
            text-decoration: underline;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 12px;
        }
        th, td {
            border: 1px solid #999;
            padding: 6px 12px;
        }
        th {
            background-color: #d9e2f3;
        }
    </style>
</head>
<body>
    <nav>
        <a href="/inner">Inner Join</a>
        <a href="/left">Left Join</a>
        <a href="/relasi">Relasi</a>
        <a href="/aktif">Anggota Aktif</a>
        <a href="/jumlah">Jumlah Pinjam</a>
    </nav>
    <h2>@yield('judul')</h2>
    @yield('isi')

    <!-- @include('partials.navbar')

    <main>
        @yield('content')
    </main>

    <footer>&copy; {{ date('Y') }}</footer>

    @stack('scripts') -->
</body>
</html>