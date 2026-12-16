@extends('layout')
@section('content')
    <div class="card" style="margin-top: 0;">
        <h3>Kelas (One-to-Many)</h3>
        <form action="{{ route('kelas.store') }}" method="POST" class="row">
            @csrf
            <input type="text" name="nama_kelas" placeholder="Nama kelas (misal: XII RPL 1)">
            <button type="submit">Tambah</button>
        </form>
        <table>
            <tr><th>Kelas</th><th>Siswa</th></tr>
            @forelse($daftarKelas as $k)
            <tr>
                <td>{{ $k->nama_kelas }}</td>
                <td>@forelse($k->siswas as $s) <span class="badge">{{ $s->nama_lengkap }}</span> @empty - @endforelse</td>
            </tr>
            @empty
            <tr><td colspan="2">Belum ada kelas.</td></tr>
            @endforelse
        </table>
    </div>

    <div class="card">
        <h3>Ekstrakurikuler (Many-to-Many)</h3>
        <form action="{{ route('ekskul.store') }}" method="POST" class="row">
            @csrf
            <input type="text" name="nama_ekskul" placeholder="Nama ekstrakurikuler (misal: Pramuka)">
            <button type="submit">Tambah</button>
        </form>
        <table>
            <tr><th>Ekstrakurikuler</th><th>Siswa</th></tr>
            @forelse($daftarEkskul as $e)
            <tr>
                <td>{{ $e->nama_ekskul }}</td>
                <td>@forelse($e->siswas as $s) <span class="badge">{{ $s->nama_lengkap }}</span> @empty - @endforelse</td>
            </tr>
            @empty
            <tr><td colspan="2">Belum ada ekstrakurikuler.</td></tr>
            @endforelse
        </table>
    </div>
@endsection
