@extends('layout')
@section('content')
    <form method="GET" class="row">
        <input type="text" name="cari" placeholder="Cari nama / no induk..." value="{{ request('cari') }}">
        <select name="kelas_id">
            <option value="">-- Semua Kelas --</option>
            @foreach($daftarKelas as $k)
                <option value="{{ $k->id }}" @selected(request('kelas_id') == $k->id)>{{ $k->nama_kelas }}</option>
            @endforeach
        </select>
        <select name="limit">
            <option value="">Semua</option>
            @foreach([5, 10, 25] as $n)
                <option value="{{ $n }}" @selected(request('limit') == $n)>{{ $n }} Terbaru</option>
            @endforeach
        </select>
        <button type="submit">Cari</button>
    </form>

    <form id="mass-form" action="{{ route('siswa.mass') }}" method="POST">@csrf</form>
    <table>
        <tr><th></th><th>No Induk</th><th>Nama</th><th>Kelas</th><th>JK</th><th>Alamat</th><th>Aksi</th></tr>
        @forelse($siswas as $s)
        <tr>
            <td><input type="checkbox" name="ids[]" value="{{ $s->id }}" form="mass-form"></td>
            <td>{{ $s->nomor_induk }}</td>
            <td>{{ $s->nama_lengkap }}</td>
            <td>{{ $s->kelas?->nama_kelas ?? '-' }}</td>
            <td>{{ $s->jenis_kelamin }}</td>
            <td>{{ $s->alamat }}</td>
            <td>
                <a href="{{ route('siswa.show', $s->id) }}">Detail</a> |
                <a href="{{ route('siswa.edit', $s->id) }}">Edit</a> |
                <form action="{{ route('siswa.destroy', $s->id) }}" method="POST" style="display:inline" onsubmit="return confirm('Hapus?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn-red">Hapus</button>
                </form>
            </td>
        </tr>
        @empty
        <tr><td colspan="7">Belum ada data siswa.</td></tr>
        @endforelse
    </table>

    <div class="row" style="margin-top:10px">
        <select name="kelas_id" form="mass-form">
            <option value="">-- Kosongkan Kelas --</option>
            @foreach($daftarKelas as $k) <option value="{{ $k->id }}">{{ $k->nama_kelas }}</option> @endforeach
        </select>
        <button type="submit" name="aksi" value="ubah_kelas" form="mass-form">Pindah Kelas</button>
        <button type="submit" name="aksi" value="hapus" form="mass-form" class="btn-red" onclick="return confirm('Hapus terpilih?')">Hapus Terpilih</button>
    </div>
@endsection
