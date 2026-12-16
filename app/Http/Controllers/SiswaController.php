<?php

namespace App\Http\Controllers;

use App\Models\Ekstrakurikuler;
use App\Models\Kelas;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class SiswaController extends Controller
{
    public function index(Request $request)
    {
        $siswas = Siswa::with('kelas')
            ->when($request->cari, fn ($q, $c) => $q->whereAny(['nama_lengkap', 'nomor_induk'], 'like', "%$c%"))
            ->when($request->kelas_id, fn ($q, $k) => $q->where('kelas_id', $k))
            ->latest()
            ->when($request->limit, fn ($q, $l) => $q->limit((int) $l))
            ->get();

        return view('siswa.index', ['siswas' => $siswas, 'daftarKelas' => Kelas::all()]);
    }

    public function create()
    {
        return view('siswa.create', ['daftarKelas' => Kelas::all(), 'daftarEkskul' => Ekstrakurikuler::all()]);
    }

    public function store(Request $request)
    {
        $siswa = Siswa::create($this->rules($request));
        $siswa->ekstrakurikulers()->sync($request->input('ekstrakurikuler_ids', []));

        return redirect()->route('siswa.index')->with('pesan', 'Data ditambah');
    }

    public function show(Siswa $siswa)
    {
        return view('siswa.show', ['siswa' => $siswa->load(['kelas', 'kartuPelajar', 'ekstrakurikulers'])]);
    }

    public function edit(Siswa $siswa)
    {
        return view('siswa.edit', [
            'siswa' => $siswa->load('ekstrakurikulers'),
            'daftarKelas' => Kelas::all(),
            'daftarEkskul' => Ekstrakurikuler::all(),
        ]);
    }

    public function update(Request $request, Siswa $siswa)
    {
        $siswa->update($this->rules($request, $siswa));
        $siswa->ekstrakurikulers()->sync($request->input('ekstrakurikuler_ids', []));

        return redirect()->route('siswa.index')->with('pesan', 'Data diubah');
    }

    public function destroy(Siswa $siswa)
    {
        $siswa->delete();

        return redirect()->route('siswa.index')->with('pesan', 'Data dipindahkan ke sampah');
    }

    public function massAction(Request $request)
    {
        $ids = $request->input('ids', []);
        if ($ids && $request->aksi === 'hapus') {
            Siswa::whereIn('id', $ids)->delete();
            return back()->with('pesan', 'Data terpilih dihapus');
        }
        if ($ids && $request->aksi === 'ubah_kelas') {
            Siswa::whereIn('id', $ids)->update(['kelas_id' => $request->kelas_id ?: null]);
            return back()->with('pesan', 'Kelas data terpilih diubah');
        }

        return back();
    }

    public function trash()
    {
        return view('siswa.trash', ['siswas' => Siswa::onlyTrashed()->latest('deleted_at')->get()]);
    }

    public function restore(int $id)
    {
        Siswa::onlyTrashed()->findOrFail($id)->restore();

        return redirect()->route('siswa.trash')->with('pesan', 'Data dipulihkan');
    }

    public function forceDelete(int $id)
    {
        Siswa::onlyTrashed()->findOrFail($id)->forceDelete();

        return redirect()->route('siswa.trash')->with('pesan', 'Data dihapus permanen');
    }

    public function simpanKartu(Request $request, Siswa $siswa)
    {
        $data = $request->validate([
            'nomor_kartu' => ['required', Rule::unique('kartu_pelajars', 'nomor_kartu')->ignore($siswa->kartuPelajar?->id)],
        ]);
        $siswa->kartuPelajar()->updateOrCreate(['siswa_id' => $siswa->id], $data);

        return redirect()->route('siswa.show', $siswa)->with('pesan', 'Kartu pelajar disimpan');
    }

    public function relasi()
    {
        return view('siswa.relasi', [
            'daftarKelas' => Kelas::with('siswas')->get(),
            'daftarEkskul' => Ekstrakurikuler::with('siswas')->get(),
        ]);
    }

    public function storeKelas(Request $request)
    {
        Kelas::create($request->validate(['nama_kelas' => 'required']));

        return redirect()->route('siswa.relasi')->with('pesan', 'Kelas ditambahkan');
    }

    public function storeEkskul(Request $request)
    {
        Ekstrakurikuler::create($request->validate(['nama_ekskul' => 'required']));

        return redirect()->route('siswa.relasi')->with('pesan', 'Ekstrakurikuler ditambahkan');
    }

    private function rules(Request $request, ?Siswa $siswa = null): array
    {
        return $request->validate([
            'kelas_id' => 'nullable|exists:kelas,id',
            'nomor_induk' => ['required', Rule::unique('siswas', 'nomor_induk')->ignore($siswa?->id)],
            'nama_lengkap' => 'required',
            'jenis_kelamin' => 'required|in:Laki-laki,Perempuan',
            'tempat_lahir' => 'required',
            'tanggal_lahir' => 'required|date',
            'alamat' => 'required',
            'nomor_telepon' => 'required',
            'email' => ['required', 'email', Rule::unique('siswas', 'email')->ignore($siswa?->id)],
        ]);
    }
}
