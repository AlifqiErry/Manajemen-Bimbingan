<?php

namespace Database\Seeders;

use App\Models\Bimbingan;
use App\Models\KetersediaanDosen;
use App\Models\PenilaianSidang;
use App\Models\Ruangan;
use App\Models\Sidang;
use App\Models\TugasAkhir;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@simta.ac.id'],
            [
                'name' => 'Koordinator Tugas Akhir',
                'role' => User::ROLE_ADMIN,
                'nim_nidn' => '198501012010011001',
                'prodi' => 'Teknik Informatika',
                'no_hp' => '08111000100',
                'password' => 'password',
            ]
        );

        $dosen1 = User::updateOrCreate(
            ['email' => 'budi.dosen@simta.ac.id'],
            [
                'name' => 'Dr. Budi Santoso, M.Kom.',
                'role' => User::ROLE_DOSEN,
                'nim_nidn' => '0412058001',
                'prodi' => 'Teknik Informatika',
                'no_hp' => '08123450001',
                'kuota_bimbingan' => 12,
                'password' => 'password',
            ]
        );

        $dosen2 = User::updateOrCreate(
            ['email' => 'siti.dosen@simta.ac.id'],
            [
                'name' => 'Siti Aminah, S.T., M.T.',
                'role' => User::ROLE_DOSEN,
                'nim_nidn' => '0418098502',
                'prodi' => 'Teknik Informatika',
                'no_hp' => '08123450002',
                'kuota_bimbingan' => 10,
                'password' => 'password',
            ]
        );

        $dosen3 = User::updateOrCreate(
            ['email' => 'hendra.dosen@simta.ac.id'],
            [
                'name' => 'Prof. Hendra Wijaya, Ph.D.',
                'role' => User::ROLE_DOSEN,
                'nim_nidn' => '0403017503',
                'prodi' => 'Sistem Informasi',
                'no_hp' => '08123450003',
                'kuota_bimbingan' => 8,
                'password' => 'password',
            ]
        );

        $dosen4 = User::updateOrCreate(
            ['email' => 'ratna.dosen@simta.ac.id'],
            [
                'name' => 'Ratna Dewi, M.Cs.',
                'role' => User::ROLE_DOSEN,
                'nim_nidn' => '0422078804',
                'prodi' => 'Teknik Informatika',
                'no_hp' => '08123450004',
                'kuota_bimbingan' => 10,
                'password' => 'password',
            ]
        );

        $mhs1 = User::updateOrCreate(
            ['email' => 'andi.mhs@simta.ac.id'],
            [
                'name' => 'Andi Pratama',
                'role' => User::ROLE_MAHASISWA,
                'nim_nidn' => '210101001',
                'prodi' => 'Teknik Informatika',
                'no_hp' => '08561110001',
                'password' => 'password',
            ]
        );

        $mhs2 = User::updateOrCreate(
            ['email' => 'nadia.mhs@simta.ac.id'],
            [
                'name' => 'Nadia Kusuma',
                'role' => User::ROLE_MAHASISWA,
                'nim_nidn' => '210101002',
                'prodi' => 'Teknik Informatika',
                'no_hp' => '08561110002',
                'password' => 'password',
            ]
        );

        $mhs3 = User::updateOrCreate(
            ['email' => 'rizky.mhs@simta.ac.id'],
            [
                'name' => 'Rizky Ramadhan',
                'role' => User::ROLE_MAHASISWA,
                'nim_nidn' => '210101003',
                'prodi' => 'Sistem Informasi',
                'no_hp' => '08561110003',
                'password' => 'password',
            ]
        );

        $ruang1 = Ruangan::updateOrCreate(
            ['kode' => 'RS-UTAMA'],
            [
                'nama' => 'Ruang Sidang Utama Lt. 3',
                'gedung' => 'Gedung Fakultas Teknik',
                'kapasitas' => 20,
                'tipe' => 'offline',
                'is_active' => true,
            ]
        );

        $ruang2 = Ruangan::updateOrCreate(
            ['kode' => 'LAB-RPL'],
            [
                'nama' => 'Ruang Seminar Lab RPL',
                'gedung' => 'Gedung B Lt. 2',
                'kapasitas' => 12,
                'tipe' => 'offline',
                'is_active' => true,
            ]
        );

        Ruangan::updateOrCreate(
            ['kode' => 'ZOOM-TA-01'],
            [
                'nama' => 'Ruang Sidang Daring 01',
                'gedung' => 'Virtual Conference',
                'kapasitas' => 50,
                'tipe' => 'online',
                'link_meeting' => 'https://meet.google.com/simta-sidang-01',
                'is_active' => true,
            ]
        );

        // Mahasiswa 1: Sudah memenuhi syarat & terjadwal sidang
        $ta1 = TugasAkhir::updateOrCreate(
            ['mahasiswa_id' => $mhs1->id],
            [
                'pembimbing1_id' => $dosen1->id,
                'pembimbing2_id' => $dosen2->id,
                'judul' => 'Optimasi Penjadwalan Kuliah Menggunakan Algoritma Genetika Berbasis Web',
                'bidang_minat' => 'Kecerdasan Buatan & Data Science',
                'abstrak' => 'Penelitian ini merancang sistem penjadwalan otomatis berbasis algoritma genetika untuk meminimalkan bentrok ruang dan waktu dosen pada lingkungan fakultas teknik.',
                'status' => 'disetujui',
                'minimal_bimbingan' => 4,
                'acc_sidang_p1' => true,
                'acc_sidang_p2' => true,
                'disetujui_pada' => now()->subMonths(3),
            ]
        );

        if ($ta1->bimbingans()->count() === 0) {
            $topiks = [
                'Bab I - Latar Belakang & Rumusan Masalah',
                'Bab II - Studi Literatur Algoritma Genetika',
                'Bab III - Perancangan Basis Data & Kromosom',
                'Bab IV - Pengujian Akurasi & Performa Sistem',
            ];
            foreach ($topiks as $idx => $topik) {
                Bimbingan::create([
                    'tugas_akhir_id' => $ta1->id,
                    'mahasiswa_id' => $mhs1->id,
                    'dosen_id' => $idx % 2 === 0 ? $dosen1->id : $dosen2->id,
                    'pertemuan_ke' => $idx + 1,
                    'tanggal_bimbingan' => now()->subDays(30 - ($idx * 6))->toDateString(),
                    'jam_mulai' => '10:00',
                    'jam_selesai' => '11:00',
                    'metode' => 'offline',
                    'lokasi_atau_link' => 'Ruang Dosen Lt. 2',
                    'topik' => $topik,
                    'deskripsi_mahasiswa' => 'Konsultasi progres dan peninjauan draft.',
                    'status' => 'selesai',
                    'catatan_dosen' => 'Sudah baik, lanjutkan ke tahap berikutnya.',
                    'verified_at' => now()->subDays(29 - ($idx * 6)),
                ]);
            }
        }

        $sidang1 = Sidang::updateOrCreate(
            ['tugas_akhir_id' => $ta1->id, 'mahasiswa_id' => $mhs1->id],
            [
                'ruangan_id' => $ruang1->id,
                'ketua_penguji_id' => $dosen3->id,
                'anggota_penguji_id' => $dosen4->id,
                'tanggal_sidang' => now()->addDays(4)->toDateString(),
                'jam_mulai' => '09:00',
                'jam_selesai' => '10:30',
                'status' => 'terjadwal',
                'catatan_penjadwalan' => 'Harap hadir 15 menit sebelum sidang dimulai.',
            ]
        );

        // Mahasiswa 2: Bimbingan selesai 4x & ACC lengkap, mengajukan sidang (menunggu jadwal)
        $ta2 = TugasAkhir::updateOrCreate(
            ['mahasiswa_id' => $mhs2->id],
            [
                'pembimbing1_id' => $dosen1->id,
                'pembimbing2_id' => null,
                'judul' => 'Deteksi Anomali Lalu Lintas Jaringan Kampus Menggunakan Isolation Forest',
                'bidang_minat' => 'Jaringan & Keamanan Siber',
                'abstrak' => 'Sistem pemantauan anomali trafik jaringan secara real-time menggunakan metode unsupervised machine learning Isolation Forest untuk mendeteksi potensi serangan DDoS.',
                'status' => 'disetujui',
                'minimal_bimbingan' => 4,
                'acc_sidang_p1' => true,
                'acc_sidang_p2' => false,
                'disetujui_pada' => now()->subMonths(2),
            ]
        );

        if ($ta2->bimbingans()->count() === 0) {
            for ($i = 1; $i <= 4; $i++) {
                Bimbingan::create([
                    'tugas_akhir_id' => $ta2->id,
                    'mahasiswa_id' => $mhs2->id,
                    'dosen_id' => $dosen1->id,
                    'pertemuan_ke' => $i,
                    'tanggal_bimbingan' => now()->subDays(25 - ($i * 4))->toDateString(),
                    'jam_mulai' => '13:00',
                    'jam_selesai' => '14:00',
                    'metode' => 'online',
                    'lokasi_atau_link' => 'https://meet.google.com/bimbingan-ta',
                    'topik' => "Pertemuan {$i} - Pembahasan Bab {$i}",
                    'deskripsi_mahasiswa' => 'Pengajuan review bab dan hasil eksperimen.',
                    'status' => 'selesai',
                    'catatan_dosen' => 'Revisi minor sudah diperbaiki dengan baik.',
                    'verified_at' => now()->subDays(24 - ($i * 4)),
                ]);
            }
            // Tambah 1 bimbingan menunggu respon
            Bimbingan::create([
                'tugas_akhir_id' => $ta2->id,
                'mahasiswa_id' => $mhs2->id,
                'dosen_id' => $dosen1->id,
                'tanggal_bimbingan' => now()->addDays(2)->toDateString(),
                'jam_mulai' => '14:00',
                'jam_selesai' => '15:00',
                'metode' => 'offline',
                'lokasi_atau_link' => 'Ruang Dosen 1',
                'topik' => 'Simulasi Presentasi Sidang Akhir',
                'deskripsi_mahasiswa' => 'Mohon izin konsultasi persiapan slide presentasi sidang.',
                'status' => 'menunggu',
            ]);
        }

        Sidang::updateOrCreate(
            ['tugas_akhir_id' => $ta2->id, 'mahasiswa_id' => $mhs2->id],
            [
                'status' => 'diajukan',
            ]
        );

        // Mahasiswa 3: Pengajuan judul baru menunggu verifikasi admin
        TugasAkhir::updateOrCreate(
            ['mahasiswa_id' => $mhs3->id],
            [
                'pembimbing1_id' => $dosen3->id,
                'judul' => 'Rancang Bangun Sistem Informasi Audit Mutu Internal Berbasis Laravel',
                'bidang_minat' => 'Sistem Informasi & Enterprise',
                'abstrak' => 'Digitalisasi proses audit mutu internal perguruan tinggi dengan fitur pelacakan temuan, tindak lanjut korektif, dan dashboard eksekutif.',
                'status' => 'menunggu',
                'minimal_bimbingan' => 8,
            ]
        );

        // Slot ketersediaan waktu dosen
        if (KetersediaanDosen::count() === 0) {
            KetersediaanDosen::create([
                'dosen_id' => $dosen1->id,
                'tipe_jadwal' => 'rutin',
                'hari_ke' => 2, // Selasa
                'jam_mulai' => '09:00',
                'jam_selesai' => '12:00',
                'untuk_kegiatan' => 'semua',
                'status' => 'tersedia',
                'catatan' => 'Ruang Dosen Lt. 2',
            ]);
            KetersediaanDosen::create([
                'dosen_id' => $dosen1->id,
                'tipe_jadwal' => 'rutin',
                'hari_ke' => 4, // Kamis
                'jam_mulai' => '13:00',
                'jam_selesai' => '16:00',
                'untuk_kegiatan' => 'bimbingan',
                'status' => 'tersedia',
                'catatan' => 'Daring / Google Meet',
            ]);
            KetersediaanDosen::create([
                'dosen_id' => $dosen2->id,
                'tipe_jadwal' => 'rutin',
                'hari_ke' => 3, // Rabu
                'jam_mulai' => '10:00',
                'jam_selesai' => '14:00',
                'untuk_kegiatan' => 'semua',
                'status' => 'tersedia',
                'catatan' => 'Lab RPL',
            ]);
            KetersediaanDosen::create([
                'dosen_id' => $dosen3->id,
                'tipe_jadwal' => 'rutin',
                'hari_ke' => 5, // Jumat
                'jam_mulai' => '08:30',
                'jam_selesai' => '11:30',
                'untuk_kegiatan' => 'sidang',
                'status' => 'tersedia',
                'catatan' => 'Gedung Fakultas Teknik',
            ]);
            KetersediaanDosen::create([
                'dosen_id' => $dosen4->id,
                'tipe_jadwal' => 'tanggal',
                'tanggal' => now()->addDays(5)->toDateString(),
                'jam_mulai' => '09:00',
                'jam_selesai' => '15:00',
                'untuk_kegiatan' => 'sidang',
                'status' => 'tersedia',
                'catatan' => 'Tersedia untuk menguji sidang',
            ]);
        }
    }
}
