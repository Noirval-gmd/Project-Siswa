<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Data Siswa</title>
    <style>
        body { font-family: system-ui, sans-serif; background: #f4f6f8; padding: 20px; color: #222; }
        .container { max-width: 900px; margin: auto; background: #fff; padding: 20px; border-radius: 8px; }
        header { display: flex; justify-content: space-between; align-items: center; border-bottom: 1px solid #e5e7eb; padding-bottom: 10px; margin-bottom: 14px; }
        nav { display: flex; gap: 12px; align-items: center; }
        nav a { text-decoration: none; color: #2563eb; font-weight: 500; }
        .alert { padding: 8px 12px; border-radius: 5px; margin-bottom: 12px; background: #dcfce7; color: #166534; }
        .error { background: #fee2e2; color: #991b1b; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        th, td { border: 1px solid #e5e7eb; padding: 7px 9px; text-align: left; }
        th { background: #f9fafb; }
        input, select, textarea { width: 100%; padding: 7px; margin: 4px 0 10px; border: 1px solid #d1d5db; border-radius: 5px; box-sizing: border-box; }
        input[type="checkbox"] { width: auto; margin: 0 5px 0 0; }
        .row { display: flex; gap: 8px; margin-bottom: 10px; }
        .row input, .row select { margin: 0; flex: 1; }
        button, a.btn { padding: 6px 12px; border: 0; border-radius: 5px; background: #2563eb; color: #fff; cursor: pointer; text-decoration: none; font-size: 14px; display: inline-block; }
        a.btn-gray { background: #6b7280; }
        button.btn-green { background: #16a34a; padding: 4px 9px; font-size: 13px; }
        button.btn-red { background: #dc2626; padding: 4px 9px; font-size: 13px; }
        .card { border: 1px solid #e5e7eb; border-radius: 6px; padding: 14px; margin-top: 14px; background: #fafafa; }
        .badge { padding: 2px 8px; border-radius: 99px; background: #e0e7ff; color: #1e40af; font-size: 12px; }
    </style>
</head>
<body>
    <div class="container">
        <header>
            <b>Aplikasi Data Siswa</b>
            <nav>
                <a href="{{ route('siswa.index') }}">Daftar</a>
                <a href="{{ route('siswa.relasi') }}">Kelas & Ekskul</a>
                <a href="{{ route('siswa.trash') }}">Sampah</a>
                <a href="{{ route('siswa.create') }}" class="btn">+ Tambah</a>
            </nav>
        </header>

        @if(session('pesan')) <div class="alert">{{ session('pesan') }}</div> @endif
        @if($errors->any())
            <div class="alert error">@foreach($errors->all() as $e) <div>{{ $e }}</div> @endforeach</div>
        @endif

        @yield('content')
    </div>
</body>
</html>
