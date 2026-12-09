<?php

namespace Tests\Feature;

use App\Models\Bimbingan;
use App\Models\Ruangan;
use App\Models\Sidang;
use App\Models\TugasAkhir;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SimtaWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_role_authorization_protects_admin_routes(): void
    {
        $mahasiswa = User::factory()->create(['role' => User::ROLE_MAHASISWA]);
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $this->actingAs($mahasiswa)
            ->get(route('admin.users.index'))
            ->assertStatus(403);

        $this->actingAs($admin)
            ->get(route('admin.users.index'))
            ->assertStatus(200);
    }

    public function test_full_bimbingan_and_sidang_scheduling_with_conflict_detection_and_grading(): void
    {
        Storage::fake('local');

        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $pembimbing = User::factory()->create(['role' => User::ROLE_DOSEN, 'name' => 'Dosen Pembimbing']);
        $penguji1 = User::factory()->create(['role' => User::ROLE_DOSEN, 'name' => 'Dosen Penguji 1']);
        $penguji2 = User::factory()->create(['role' => User::ROLE_DOSEN, 'name' => 'Dosen Penguji 2']);
        $mhs1 = User::factory()->create(['role' => User::ROLE_MAHASISWA, 'nim_nidn' => '2101001']);
        $mhs2 = User::factory()->create(['role' => User::ROLE_MAHASISWA, 'nim_nidn' => '2101002']);

        $ruangan = Ruangan::create([
            'kode' => 'R-101',
            'nama' => 'Ruang Sidang 101',
            'kapasitas' => 15,
            'tipe' => 'offline',
            'is_active' => true,
        ]);

        // 1. Mahasiswa mengajukan judul TA
        $this->actingAs($mhs1)->post(route('tugas-akhir.store'), [
            'judul' => 'Sistem Deteksi Plagiarisme Berbasis NLP',
            'bidang_minat' => 'Kecerdasan Buatan',
            'abstrak' => 'Abstrak penelitian tentang deteksi kemiripan dokumen menggunakan transformer.',
            'berkas_proposal' => UploadedFile::fake()->create('proposal.pdf', 100, 'application/pdf'),
        ])->assertRedirect(route('tugas-akhir.index'));

        $ta1 = TugasAkhir::where('mahasiswa_id', $mhs1->id)->firstOrFail();
        $this->assertSame('menunggu', $ta1->status);

        // 2. Admin menyetujui judul & menetapkan pembimbing + min 2 bimbingan
        $this->actingAs($admin)->patch(route('tugas-akhir.verifikasi', $ta1), [
            'status' => 'disetujui',
            'pembimbing1_id' => $pembimbing->id,
            'minimal_bimbingan' => 2,
        ])->assertRedirect()->assertSessionHasNoErrors();

        $ta1->refresh();
        $this->assertSame('disetujui', $ta1->status);

        // 3. Mahasiswa mengajukan 2x bimbingan & dosen memverifikasi selesai (ACC)
        for ($i = 1; $i <= 2; $i++) {
            $this->actingAs($mhs1)->post(route('bimbingan.store'), [
                'dosen_id' => $pembimbing->id,
                'tanggal_bimbingan' => now()->addDays($i)->toDateString(),
                'jam_mulai' => '10:00',
                'jam_selesai' => '11:00',
                'metode' => 'offline',
                'topik' => "Bimbingan Bab {$i}",
            ])->assertSessionHasNoErrors();
        }

        $bimbingans = Bimbingan::where('tugas_akhir_id', $ta1->id)->get();
        $this->assertCount(2, $bimbingans);

        foreach ($bimbingans as $b) {
            $this->actingAs($pembimbing)->patch(route('bimbingan.hasil', $b), [
                'status' => 'selesai',
                'catatan_dosen' => 'Mantap, lanjutkan.',
            ])->assertSessionHasNoErrors();
        }

        // Sebelum ACC pembimbing, mahasiswa belum bisa daftar sidang
        $this->actingAs($mhs1)->post(route('sidang.store'), [
            'berkas_naskah' => UploadedFile::fake()->create('naskah.pdf', 200, 'application/pdf'),
        ])->assertSessionHas('error');

        // 4. Pembimbing memberi ACC layak sidang
        $this->actingAs($pembimbing)->patch(route('tugas-akhir.acc-sidang', $ta1))
            ->assertSessionHasNoErrors();

        $this->assertTrue($ta1->fresh()->isLayakSidang());

        // 5. Mahasiswa mendaftar sidang
        $this->actingAs($mhs1)->post(route('sidang.store'), [
            'berkas_naskah' => UploadedFile::fake()->create('naskah.pdf', 200, 'application/pdf'),
        ])->assertSessionHasNoErrors();

        $sidang1 = Sidang::where('tugas_akhir_id', $ta1->id)->firstOrFail();
        $this->assertSame('diajukan', $sidang1->status);

        // 6. Admin tidak boleh menjadwalkan pembimbing sebagai penguji
        $tanggal = now()->addDays(7)->toDateString();
        $this->actingAs($admin)->patch(route('sidang.jadwalkan', $sidang1), [
            'ruangan_id' => $ruangan->id,
            'ketua_penguji_id' => $pembimbing->id,
            'anggota_penguji_id' => $penguji2->id,
            'tanggal_sidang' => $tanggal,
            'jam_mulai' => '09:00',
            'jam_selesai' => '10:30',
        ])->assertSessionHasErrors('jadwal');

        // 7. Admin menjadwalkan sidang1 secara valid
        $this->actingAs($admin)->patch(route('sidang.jadwalkan', $sidang1), [
            'ruangan_id' => $ruangan->id,
            'ketua_penguji_id' => $penguji1->id,
            'anggota_penguji_id' => $penguji2->id,
            'tanggal_sidang' => $tanggal,
            'jam_mulai' => '09:00',
            'jam_selesai' => '10:30',
        ])->assertSessionHasNoErrors();

        $this->assertSame('terjadwal', $sidang1->fresh()->status);

        // 8. Sidang mahasiswa ke-2 di ruangan dan jam beririsan harus ditolak karena bentrok!
        $ta2 = TugasAkhir::create([
            'mahasiswa_id' => $mhs2->id,
            'pembimbing1_id' => $pembimbing->id,
            'judul' => 'TA Mahasiswa 2',
            'bidang_minat' => 'RPL',
            'abstrak' => 'Abstrak TA mahasiswa kedua untuk pengujian bentrok jadwal.',
            'status' => 'disetujui',
            'minimal_bimbingan' => 1,
            'acc_sidang_p1' => true,
        ]);
        $sidang2 = Sidang::create([
            'tugas_akhir_id' => $ta2->id,
            'mahasiswa_id' => $mhs2->id,
            'status' => 'diajukan',
        ]);

        $this->actingAs($admin)->patch(route('sidang.jadwalkan', $sidang2), [
            'ruangan_id' => $ruangan->id,
            'ketua_penguji_id' => $penguji1->id,
            'tanggal_sidang' => $tanggal,
            'jam_mulai' => '10:00',
            'jam_selesai' => '11:30',
        ])->assertSessionHasErrors('jadwal');

        // 9. Dosen menginput penilaian & finalisasi kelulusan
        $this->actingAs($penguji1)->post(route('sidang.nilai', $sidang1), [
            'nilai_presentasi' => 90,
            'nilai_penguasaan' => 85,
            'nilai_metodologi' => 88,
            'nilai_penulisan' => 82,
            'rekomendasi' => 'lulus',
            'catatan' => 'Sangat baik.',
        ])->assertSessionHasNoErrors();

        $sidang1->refresh();
        $this->assertEquals(86.30, (float) $sidang1->nilai_akhir);
        $this->assertSame('A', $sidang1->nilai_huruf);

        $this->actingAs($penguji1)->patch(route('sidang.finalisasi', $sidang1), [
            'status' => 'lulus',
            'catatan_revisi' => 'Tidak ada revisi mayor.',
        ])->assertSessionHasNoErrors();

        $this->assertSame('lulus', $sidang1->fresh()->status);
    }

    public function test_all_role_pages_render_without_errors(): void
    {
        $this->seed();

        $admin = User::where('role', User::ROLE_ADMIN)->firstOrFail();
        $dosen = User::where('role', User::ROLE_DOSEN)->firstOrFail();
        $mhs = User::where('role', User::ROLE_MAHASISWA)->firstOrFail();

        $this->get(route('landing'))->assertStatus(200);
        $this->get(route('login'))->assertStatus(200);
        $this->get(route('register'))->assertStatus(200);

        foreach ([$admin, $dosen, $mhs] as $user) {
            $this->actingAs($user)->get(route('dashboard'))->assertStatus(200);
            $this->actingAs($user)->get(route('tugas-akhir.index'))->assertStatus(200);
            $this->actingAs($user)->get(route('bimbingan.index'))->assertStatus(200);
            $this->actingAs($user)->get(route('ketersediaan.index'))->assertStatus(200);
            $this->actingAs($user)->get(route('sidang.index'))->assertStatus(200);
            $this->actingAs($user)->get(route('laporan.index'))->assertStatus(200);
            $this->actingAs($user)->get(route('profile.edit'))->assertStatus(200);
        }

        // Halaman khusus Mahasiswa
        $this->actingAs($mhs)->get(route('sidang.pendaftaran'))->assertStatus(200);

        // Halaman khusus Dosen
        $this->actingAs($dosen)->get(route('bimbingan.validasi'))->assertStatus(200);
        $this->actingAs($dosen)->get(route('sidang.penilaian.index'))->assertStatus(200);
        $sidangTerjadwal = Sidang::where('status', 'terjadwal')->firstOrFail();
        $this->actingAs($dosen)->get(route('sidang.penilaian.show', $sidangTerjadwal))->assertStatus(200);

        // Halaman khusus Admin
        $this->actingAs($admin)->get(route('sidang.penjadwalan'))->assertStatus(200);
        $this->actingAs($admin)->get(route('admin.users.index'))->assertStatus(200);
        $this->actingAs($admin)->get(route('admin.ruangans.index'))->assertStatus(200);

        // Ekspor PDF Laporan
        $pdfResponse = $this->actingAs($admin)->get(route('laporan.pdf'));
        $pdfResponse->assertStatus(200);
        $this->assertStringContainsString('application/pdf', (string) $pdfResponse->headers->get('content-type'));
    }

    public function test_lecturer_can_manage_availability_slots_and_conflict_checker_warns_unavailable(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $pembimbing = User::factory()->create(['role' => User::ROLE_DOSEN]);
        $penguji = User::factory()->create(['role' => User::ROLE_DOSEN]);
        $mhs = User::factory()->create(['role' => User::ROLE_MAHASISWA]);

        $ta = TugasAkhir::create([
            'mahasiswa_id' => $mhs->id,
            'pembimbing1_id' => $pembimbing->id,
            'judul' => 'Uji Ketersediaan Dosen',
            'bidang_minat' => 'RPL',
            'abstrak' => 'Abstrak uji ketersediaan dosen pada penjadwalan sidang akhir.',
            'status' => 'disetujui',
        ]);

        $tanggal = now()->addDays(10)->toDateString();

        $this->actingAs($penguji)->post(route('ketersediaan.store'), [
            'tipe_jadwal' => 'tanggal',
            'tanggal' => $tanggal,
            'jam_mulai' => '09:00',
            'jam_selesai' => '11:00',
            'untuk_kegiatan' => 'sidang',
            'status' => 'tidak_tersedia',
            'catatan' => 'Rapat prodi',
        ])->assertRedirect()->assertSessionHasNoErrors();

        $res = $this->actingAs($admin)->getJson(route('sidang.cek-bentrok', [
            'tugas_akhir_id' => $ta->id,
            'tanggal_sidang' => $tanggal,
            'jam_mulai' => '09:30',
            'jam_selesai' => '10:30',
            'ketua_penguji_id' => $penguji->id,
        ]));

        $res->assertStatus(200)
            ->assertJson(['ok' => true]);
        $this->assertNotEmpty($res->json('warnings'));
    }
}
