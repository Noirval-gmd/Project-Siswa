@extends('layout')
@section('content')
    <h3>Data Siswa Terhapus (Soft Delete)</h3>
    <table>
        <tr>
            <th>No Induk</th><th>Nama</th><th>Kelas</th><th>Dihapus Pada</th><th>Aksi</th>
        </tr>
        @forelse($siswas as $s)
        <tr>
            <td>{{ $s->nomor_induk }}</td>
            <td>{{ $s->nama_lengkap }}</td>
            <td>{{ $s->kelas?->nama_kelas ?? '-' }}</td>
            <td>{{ $s->deleted_at }}</td>
            <td>
                <form action="{{ route('siswa.restore', $s->id) }}" method="POST" style="display:inline">
                    @csrf @method('PATCH')
                    <button type="submit" class="btn-green">Pulihkan</button>
                </form>
                <form action="{{ route('siswa.force-delete', $s->id) }}" method="POST" style="display:inline" onsubmit="return confirm('Hapus permanen data siswa ini? Data tidak dapat dikembalikan!')">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn-red">Hapus Permanen</button>
                </form>
            </td>
        </tr>
        @empty
        <tr><td colspan="5">Tidak ada data di sampah.</td></tr>
        @endforelse
    </table>
@endsection
