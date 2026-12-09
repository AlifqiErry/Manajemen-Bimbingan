<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan SIMTA</title>
    <style>
        body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #1e293b; margin: 18px; }
        .header { text-align: center; border-bottom: 2px solid #0f172a; padding-bottom: 10px; margin-bottom: 16px; }
        .header h1 { margin: 0; font-size: 16px; }
        .header p { margin: 4px 0 0; font-size: 10px; color: #475569; }
        .summary { width: 100%; border-collapse: collapse; margin-bottom: 16px; }
        .summary td { border: 1px solid #cbd5e1; padding: 8px; background: #f8fafc; width: 25%; }
        .summary .label { font-size: 9px; color: #64748b; text-transform: uppercase; display: block; }
        .summary .val { font-size: 14px; font-weight: bold; color: #0f172a; }
        h2 { font-size: 12px; margin: 14px 0 6px; color: #0f172a; }
        table.data { width: 100%; border-collapse: collapse; margin-bottom: 14px; }
        table.data th, table.data td { border: 1px solid #cbd5e1; padding: 6px; text-align: left; vertical-align: top; }
        table.data th { background: #e2e8f0; font-weight: bold; font-size: 10px; }
        .center { text-align: center !important; }
    </style>
</head>
<body>
    <div class="header">
        <h1>LAPORAN REKAPITULASI BIMBINGAN TUGAS AKHIR &amp; SIDANG AKHIR</h1>
        <p>SIMTA — Dicetak pada {{ $generatedAt->translatedFormat('d F Y H:i') }} WIB
            @if($prodi) | Prodi: {{ $prodi }} @endif
        </p>
    </div>

    <table class="summary">
        <tr>
            <td><span class="label">Total Tugas Akhir</span><span class="val">{{ $ringkasan['total_ta'] }} ({{ $ringkasan['ta_disetujui'] }} Disetujui)</span></td>
            <td><span class="label">Bimbingan ACC</span><span class="val">{{ $ringkasan['total_bimbingan_acc'] }} Pertemuan</span></td>
            <td><span class="label">Total Sidang</span><span class="val">{{ $ringkasan['total_sidang'] }} ({{ $ringkasan['sidang_lulus'] }} Lulus)</span></td>
            <td><span class="label">Rata-rata Nilai</span><span class="val">{{ $ringkasan['rata_nilai'] ? number_format((float)$ringkasan['rata_nilai'], 2) : '-' }}</span></td>
        </tr>
    </table>

    <h2>1. Rekapitulasi Tugas Akhir &amp; Progres Bimbingan</h2>
    <table class="data">
        <thead>
            <tr>
                <th>NIM</th>
                <th>Mahasiswa</th>
                <th>Prodi</th>
                <th>Judul Tugas Akhir</th>
                <th>Pembimbing</th>
                <th class="center">Bimbingan ACC</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($tugasAkhirs as $ta)
                <tr>
                    <td>{{ $ta->mahasiswa?->nim_nidn }}</td>
                    <td>{{ $ta->mahasiswa?->name }}</td>
                    <td>{{ $ta->mahasiswa?->prodi }}</td>
                    <td>{{ $ta->judul }}</td>
                    <td>
                        P1: {{ $ta->pembimbing1?->name ?? '-' }}
                        @if($ta->pembimbing2)<br>P2: {{ $ta->pembimbing2->name }}@endif
                    </td>
                    <td class="center">{{ $ta->bimbingan_acc_count }} / {{ $ta->minimal_bimbingan }}</td>
                    <td>{{ $ta->statusBadge()['label'] }}</td>
                </tr>
            @empty
                <tr><td colspan="7" class="center">Tidak ada data tugas akhir.</td></tr>
            @endforelse
        </tbody>
    </table>

    <h2>2. Rekapitulasi Jadwal &amp; Hasil Sidang Akhir</h2>
    <table class="data">
        <thead>
            <tr>
                <th>Tanggal &amp; Jam</th>
                <th>Mahasiswa</th>
                <th>Ruangan</th>
                <th>Penguji</th>
                <th class="center">Nilai Akhir</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($sidangs as $s)
                <tr>
                    <td>
                        {{ $s->tanggal_sidang?->format('d/m/Y') ?? '-' }}
                        @if($s->jam_mulai) ({{ $s->jam_mulai }}-{{ $s->jam_selesai }}) @endif
                    </td>
                    <td>{{ $s->mahasiswa?->name }} ({{ $s->mahasiswa?->nim_nidn }})</td>
                    <td>{{ $s->ruangan?->nama ?? '-' }}</td>
                    <td>
                        Ketua: {{ $s->ketuaPenguji?->name ?? '-' }}
                        @if($s->anggotaPenguji)<br>Anggota: {{ $s->anggotaPenguji->name }}@endif
                    </td>
                    <td class="center">{{ $s->nilai_akhir ? $s->nilai_akhir . ' (' . $s->nilai_huruf . ')' : '-' }}</td>
                    <td>{{ $s->statusBadge()['label'] }}</td>
                </tr>
            @empty
                <tr><td colspan="6" class="center">Tidak ada data sidang akhir.</td></tr>
            @endforelse
        </tbody>
    </table>

    @if($dosens->isNotEmpty())
        <h2>3. Rekapitulasi Beban Dosen</h2>
        <table class="data">
            <thead>
                <tr>
                    <th>NIDN</th>
                    <th>Nama Dosen</th>
                    <th>Prodi</th>
                    <th class="center">Bimbingan Aktif</th>
                    <th class="center">Kuota</th>
                    <th class="center">Sesi ACC</th>
                    <th class="center">Menguji</th>
                </tr>
            </thead>
            <tbody>
                @foreach($dosens as $d)
                    <tr>
                        <td>{{ $d->nim_nidn ?? '-' }}</td>
                        <td>{{ $d->name }}</td>
                        <td>{{ $d->prodi ?? '-' }}</td>
                        <td class="center">{{ $d->total_bimbingan_mhs }}</td>
                        <td class="center">{{ $d->kuota_bimbingan }}</td>
                        <td class="center">{{ $d->total_sesi_acc }}</td>
                        <td class="center">{{ $d->total_menguji }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @endif
</body>
</html>
