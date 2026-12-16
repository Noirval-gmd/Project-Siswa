No Induk <input type="text" name="nomor_induk" value="{{ old('nomor_induk', $siswa->nomor_induk ?? '') }}">
Nama <input type="text" name="nama_lengkap" value="{{ old('nama_lengkap', $siswa->nama_lengkap ?? '') }}">
Kelas
<select name="kelas_id">
    <option value="">-- Pilih Kelas --</option>
    @foreach($daftarKelas as $k)
        <option value="{{ $k->id }}" @selected(old('kelas_id', $siswa->kelas_id ?? '') == $k->id)>{{ $k->nama_kelas }}</option>
    @endforeach
</select>
Jenis Kelamin
<select name="jenis_kelamin">
    <option value="Laki-laki" @selected(old('jenis_kelamin', $siswa->jenis_kelamin ?? '') == 'Laki-laki')>Laki-laki</option>
    <option value="Perempuan" @selected(old('jenis_kelamin', $siswa->jenis_kelamin ?? '') == 'Perempuan')>Perempuan</option>
</select>
Tempat Lahir <input type="text" name="tempat_lahir" value="{{ old('tempat_lahir', $siswa->tempat_lahir ?? '') }}">
Tanggal Lahir <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir', $siswa->tanggal_lahir ?? '') }}">
Alamat <textarea name="alamat">{{ old('alamat', $siswa->alamat ?? '') }}</textarea>
Telepon <input type="text" name="nomor_telepon" value="{{ old('nomor_telepon', $siswa->nomor_telepon ?? '') }}">
Email <input type="email" name="email" value="{{ old('email', $siswa->email ?? '') }}">

@if($daftarEkskul->isNotEmpty())
    @php $dipilih = old('ekstrakurikuler_ids', isset($siswa) ? $siswa->ekstrakurikulers->pluck('id')->all() : []); @endphp
    <div>Ekstrakurikuler</div>
    <div class="row">
        @foreach($daftarEkskul as $e)
            <label><input type="checkbox" name="ekstrakurikuler_ids[]" value="{{ $e->id }}" @checked(in_array($e->id, $dipilih))>{{ $e->nama_ekskul }}</label>
        @endforeach
    </div>
@endif

<button type="submit">Simpan</button>
<a href="{{ route('siswa.index') }}" class="btn btn-gray">Batal</a>
