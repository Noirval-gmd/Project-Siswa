<?php

namespace Tests\Feature;

use App\Models\Ekstrakurikuler;
use App\Models\Kelas;
use App\Models\Siswa;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SiswaEloquentFeaturesTest extends TestCase
{
    use RefreshDatabase;

    public function test_crud_soft_delete_restore_and_force_delete(): void
    {
        $kelas = Kelas::create(['nama_kelas' => 'XII RPL 1']);
        $ekskul = Ekstrakurikuler::create(['nama_ekskul' => 'Pramuka']);

        $this->post(route('siswa.store'), [
            'kelas_id' => $kelas->id,
            'ekstrakurikuler_ids' => [$ekskul->id],
            'nomor_induk' => '2026001',
            'nama_lengkap' => 'Ahmad Fauzi',
            'jenis_kelamin' => 'Laki-laki',
            'tempat_lahir' => 'Malang',
            'tanggal_lahir' => '2008-05-10',
            'alamat' => 'Jl. Merdeka No. 1',
            'nomor_telepon' => '08123456789',
            'email' => 'ahmad@example.com',
        ])->assertRedirect(route('siswa.index'));

        $siswa = Siswa::firstOrFail();
        $this->assertTrue($siswa->kelas->is($kelas));
        $this->assertTrue($siswa->ekstrakurikulers->contains($ekskul));

        $this->get(route('siswa.index', ['cari' => 'Ahmad', 'kelas_id' => $kelas->id]))
            ->assertOk()
            ->assertSee('Ahmad Fauzi');

        $this->post(route('siswa.kartu', $siswa), ['nomor_kartu' => 'KP-001'])
            ->assertRedirect(route('siswa.show', $siswa));
        $this->assertEquals('KP-001', $siswa->fresh()->kartuPelajar->nomor_kartu);

        $this->delete(route('siswa.destroy', $siswa))->assertRedirect(route('siswa.index'));
        $this->assertSoftDeleted('siswas', ['id' => $siswa->id]);

        $this->get(route('siswa.trash'))->assertOk()->assertSee('Ahmad Fauzi');

        $this->patch(route('siswa.restore', $siswa->id))->assertRedirect(route('siswa.trash'));
        $this->assertDatabaseHas('siswas', ['id' => $siswa->id, 'deleted_at' => null]);

        $this->delete(route('siswa.destroy', $siswa));
        $this->delete(route('siswa.force-delete', $siswa->id))->assertRedirect(route('siswa.trash'));
        $this->assertDatabaseMissing('siswas', ['id' => $siswa->id]);
    }

    public function test_relasi_page_and_creation(): void
    {
        $this->post(route('kelas.store'), ['nama_kelas' => 'XI TKJ 2'])->assertRedirect(route('siswa.relasi'));
        $this->post(route('ekskul.store'), ['nama_ekskul' => 'Robotik'])->assertRedirect(route('siswa.relasi'));

        $this->get(route('siswa.relasi'))
            ->assertOk()
            ->assertSee('XI TKJ 2')
            ->assertSee('Robotik');
    }

    public function test_mass_update_and_mass_delete(): void
    {
        $kelas = Kelas::create(['nama_kelas' => 'XII RPL 2']);
        $s1 = Siswa::create([
            'nomor_induk' => '101', 'nama_lengkap' => 'Siti', 'jenis_kelamin' => 'Perempuan',
            'tempat_lahir' => 'Malang', 'tanggal_lahir' => '2008-01-01', 'alamat' => 'Jl. A',
            'nomor_telepon' => '0811', 'email' => 'siti@example.com',
        ]);
        $s2 = Siswa::create([
            'nomor_induk' => '102', 'nama_lengkap' => 'Budi', 'jenis_kelamin' => 'Laki-laki',
            'tempat_lahir' => 'Malang', 'tanggal_lahir' => '2008-01-02', 'alamat' => 'Jl. B',
            'nomor_telepon' => '0812', 'email' => 'budi@example.com',
        ]);

        $this->post(route('siswa.mass'), ['ids' => [$s1->id, $s2->id], 'aksi' => 'ubah_kelas', 'kelas_id' => $kelas->id])
            ->assertRedirect();
        $this->assertEquals($kelas->id, $s1->fresh()->kelas_id);
        $this->assertEquals($kelas->id, $s2->fresh()->kelas_id);

        $this->post(route('siswa.mass'), ['ids' => [$s1->id, $s2->id], 'aksi' => 'hapus'])
            ->assertRedirect();
        $this->assertSoftDeleted('siswas', ['id' => $s1->id]);
        $this->assertSoftDeleted('siswas', ['id' => $s2->id]);
    }
}
