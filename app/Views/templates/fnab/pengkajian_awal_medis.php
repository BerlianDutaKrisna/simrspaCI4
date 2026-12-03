<?php
$physicalImage = $pengkajianAwalMedis['pemeriksaan_fisik_gambar'] ?? '';
$hasPhysicalImage = is_string($physicalImage)
    && preg_match('/^data:image\/(?:png|jpe?g|webp);base64,/i', $physicalImage);
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengkajian Awal Medis - <?= esc($frs['nama_pasien'] ?? '') ?></title>
    <style>
        body {
            color: #222;
            font-family: Arial, sans-serif;
            font-size: 12px;
            margin: 24px auto;
            max-width: 900px;
        }
        header {
            border-bottom: 2px solid #222;
            margin-bottom: 20px;
            padding-bottom: 12px;
            text-align: center;
        }
        h1 {
            font-size: 20px;
            margin: 0 0 6px;
        }
        h2 {
            border-bottom: 1px solid #888;
            font-size: 14px;
            margin: 20px 0 10px;
            padding-bottom: 5px;
        }
        table {
            border-collapse: collapse;
            width: 100%;
        }
        th, td {
            border: 1px solid #777;
            padding: 7px;
            text-align: left;
            vertical-align: top;
        }
        th {
            width: 25%;
        }
        .medical-value {
            min-height: 28px;
            white-space: pre-wrap;
        }
        .physical-image {
            display: block;
            height: auto;
            margin: 0 auto;
            max-height: 560px;
            max-width: 100%;
        }
        .actions {
            margin: 16px 0;
            text-align: right;
        }
        .actions button {
            cursor: pointer;
            padding: 8px 14px;
        }
        @media print {
            body {
                margin: 0;
                max-width: none;
            }
            .actions {
                display: none;
            }
        }
    </style>
</head>
<body>
    <div class="actions">
        <button type="button" onclick="window.print()">Cetak</button>
    </div>

    <header>
        <h1>PENGKAJIAN AWAL MEDIS</h1>
        <div>Fine Needle Aspiration Biopsy</div>
    </header>

    <table>
        <tr>
            <th>Nama Pasien</th>
            <td><?= esc($frs['nama_pasien'] ?? '-') ?></td>
            <th>No. Rekam Medis</th>
            <td><?= esc($frs['norm_pasien'] ?? '-') ?></td>
        </tr>
        <tr>
            <th>No. Registrasi</th>
            <td><?= esc($pengkajianNoRawat ?? '-') ?></td>
            <th>Waktu Pengkajian</th>
            <td><?= esc($pengkajianAwalMedis['waktu_pengkajian'] ?? '-') ?></td>
        </tr>
        <tr>
            <th>Tanggal Lahir</th>
            <td><?= esc($frs['tanggal_lahir_pasien'] ?? '-') ?></td>
            <th>Jenis Kelamin Anatomi</th>
            <td><?= ($pengkajianAwalMedis['bg_gender_anatomy'] ?? '') === 'P' ? 'Perempuan' : (($pengkajianAwalMedis['bg_gender_anatomy'] ?? '') === 'L' ? 'Laki-laki' : '-') ?></td>
        </tr>
    </table>

    <h2>Anamnesis</h2>
    <table>
        <tr><th>Keluhan Utama</th><td class="medical-value"><?= esc($pengkajianAwalMedis['keluhan_utama'] ?? '-') ?></td></tr>
        <tr><th>Riwayat Penyakit</th><td class="medical-value"><?= esc($pengkajianAwalMedis['riwayat_penyakit'] ?? '-') ?></td></tr>
        <tr><th>Riwayat Pengobatan</th><td class="medical-value"><?= esc($pengkajianAwalMedis['riwayat_pengobatan'] ?? '-') ?></td></tr>
    </table>

    <h2>Pemeriksaan Fisik</h2>
    <?php if ($hasPhysicalImage): ?>
        <img class="physical-image" src="<?= esc($physicalImage, 'attr') ?>" alt="Gambar pemeriksaan fisik">
    <?php else: ?>
        <p>Gambar pemeriksaan fisik tidak tersedia.</p>
    <?php endif; ?>

    <h2>Diagnosis dan Rencana</h2>
    <table>
        <tr><th>Diagnosis</th><td class="medical-value"><?= esc($pengkajianAwalMedis['diagnosis'] ?? '-') ?></td></tr>
        <tr><th>Terapi/Tindakan</th><td class="medical-value"><?= esc($pengkajianAwalMedis['terapi_tindakan'] ?? '-') ?></td></tr>
        <tr><th>Rencana Kerja</th><td class="medical-value"><?= esc($pengkajianAwalMedis['rencana_kerja'] ?? '-') ?></td></tr>
        <tr><th>Catatan Penting</th><td class="medical-value"><?= esc($pengkajianAwalMedis['catatan_penting'] ?? '-') ?></td></tr>
    </table>
</body>
</html>
