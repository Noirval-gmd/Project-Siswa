@extends('layout')
@section('content')
    <p><b>No Induk:</b> {{ $siswa->nomor_induk }}</p>
    <p><b>Nama:</b> {{ $siswa->nama_lengkap }}</p>
    <p><b>Kelas:</b> {{ $siswa->kelas?->nama_kelas ?? '-' }}</p>
    <p><b>Jenis Kelamin:</b> {{ $siswa->jenis_kelamin }}</p>
    <p><b>TTL:</b> {{ $siswa->tempat_lahir }}, {{ $siswa->tanggal_lahir }}</p>
    <p><b>Alamat:</b> {{ $siswa->alamat }}</p>
    <p><b>Telepon:</b> {{ $siswa->nomor_telepon }}</p>
    <p><b>Email:</b> {{ $siswa->email }}</p>
    <p>
        <b>Ekstrakurikuler:</b>
        @forelse($siswa->ekstrakurikulers as $e) <span class="badge">{{ $e->nama_ekskul }}</span> @empty - @endforelse
    </p>

    <div class="card">
        <b>Kartu Pelajar (One-to-One):</b> {{ $siswa->kartuPelajar?->nomor_kartu ?? 'Belum ada' }}
        <form action="{{ route('siswa.kartu', $siswa) }}" method="POST" class="row" style="margin-top:8px">
            @csrf
            <input type="text" name="nomor_kartu" placeholder="Nomor Kartu" value="{{ old('nomor_kartu', $siswa->kartuPelajar?->nomor_kartu) }}">
            <button type="submit">Simpan Kartu</button>
        </form>
    </div>

    <div style="margin-top: 14px;">
        <a href="{{ route('siswa.index') }}" class="btn btn-gray">Kembali</a>
    </div>
@endsection
