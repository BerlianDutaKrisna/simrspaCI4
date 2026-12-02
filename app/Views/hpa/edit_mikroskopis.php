<?= $this->include('templates/hpa/header_edit'); ?>
<?= $this->include('templates/dashboard/navbar_dashboard'); ?>

<div class="container-fluid">
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Edit Mikroskopis</h6>
        </div>
        <div class="card-body">
            <h1>Edit Data Mikroskopis Histopatologi</h1>
            <a href="<?= base_url('pembacaan_hpa/index') ?>" class="btn btn-primary mb-3"><i class="fas fa-reply"></i> Kembali</a>

            <!-- Form -->
            <form id="form-hpa" method="POST" enctype="multipart/form-data">
                <?= csrf_field(); ?>
                <input type="hidden" name="id_hpa" value="<?= $hpa['id_hpa'] ?>">
                <input type="hidden" name="id_pemotongan_hpa" value="<?= $pemotongan_hpa['id_pemotongan_hpa'] ?>">
                <input type="hidden" name="id_pembacaan_hpa" value="<?= $pembacaan_hpa['id_pembacaan_hpa'] ?>">
                <input type="hidden" name="id_user_pembacaan_hpa" value="<?= esc($id_user) ?>">
                <input type="hidden" name="id_mutu_hpa" value="<?= $mutu_hpa['id_mutu_hpa'] ?>">
                <input type="hidden" name="total_nilai_mutu_hpa" value="<?= $mutu_hpa['total_nilai_mutu_hpa']; ?>">
                <input type="hidden" name="page_source" value="edit_mikroskopis">



                <!-- Kolom Kode HPA dan Diagnosa -->
                <div class="form-group row">
                    <label class="col-sm-2 col-form-label">Kode HPA</label>
                    <div class="col-sm-4">
                        <input type="text" name="kode_hpa" value="<?= $hpa['kode_hpa'] ?? '' ?>" class="form-control">
                    </div>

                    <label class="col-sm-2 col-form-label">Diagnosa</label>
                    <div class="col-sm-4">
                        <input type="text" name="diagnosa_klinik" value="<?= $hpa['diagnosa_klinik'] ?? '' ?>" class="form-control form-control-user">
                    </div>
                </div>

                <!-- Kolom Nama Pasien dan Dokter Pengirim -->
                <div class="form-group row">
                    <label class="col-sm-2 col-form-label">Nama Pasien</label>
                    <div class="col-sm-4">
                        <p>&nbsp<?= $hpa['nama_pasien'] ?? '' ?></p>
                    </div>

                    <label class="col-sm-2 col-form-label">Dokter Pengirim</label>
                    <div class="col-sm-4">
                        <input type="text" name="dokter_pengirim" value="<?= $hpa['dokter_pengirim'] ?? '' ?>" class="form-control form-control-user">
                    </div>
                </div>

                <!-- tanggal lahir dan Alamat -->
                <div class="form-group row">
                    <label class="col-sm-2 col-form-label">Tanggal Lahir</label>
                    <div class="col-sm-4">
                        <p>&nbsp;<?php
                                    if (!empty($hpa['tanggal_lahir_pasien'])) {
                                        $tgl_lahir = new DateTime($hpa['tanggal_lahir_pasien']);
                                        $today = new DateTime();
                                        $usia = $today->diff($tgl_lahir)->y;

                                        // Format: DD-MM-YYYY (Usia: X tahun)
                                        echo $tgl_lahir->format('d-m-Y') . ' (' . $usia . ' thn)';
                                    } else {
                                        echo '-';
                                    }
                                    ?></p>
                    </div>

                    <label class="col-sm-2 col-form-label">Alamat</label>
                    <div class="col-sm-4">
                        <p>&nbsp;<?= $hpa['alamat_pasien'] ?? '' ?></p>
                    </div>
                </div>

                <!-- Kolom Norm Pasien dan Unit Asal -->
                <div class="form-group row">
                    <label class="col-sm-2 col-form-label">Norm Pasien</label>
                    <div class="col-sm-4">
                        <p>&nbsp<?= $hpa['norm_pasien'] ?? '' ?></p>
                    </div>

                    <label class="col-sm-2 col-form-label">Unit Asal</label>
                    <div class="col-sm-4">
                        <input type="text" name="unit_asal" value="<?= $hpa['unit_asal'] ?? '' ?>" class="form-control form-control-user">
                    </div>
                </div>

                <!-- Kolom Tindakan Spesimen dan Tanggal Permintaan -->
                <div class="form-group row">
                    <label class="col-sm-2 col-form-label">Tindakan Spesimen</label>
                    <div class="col-sm-4">
                        <input type="text" name="tindakan_spesimen" value="<?= $hpa['tindakan_spesimen'] ?? '' ?>" class="form-control form-control-user">
                    </div>

                    <label class="col-sm-2 col-form-label">Tanggal Permintaan</label>
                    <div class="col-sm-4">
                        <input type="date" name="tanggal_permintaan" value="<?= $hpa['tanggal_permintaan'] ?? '' ?>" class="form-control form-control-user">
                    </div>
                </div>

                <!-- Kolom Lokasi Spesimen dan Tanggal Hasil -->
                <div class="form-group row">
                    <label class="col-sm-2 col-form-label">Lokasi Spesimen</label>
                    <div class="col-sm-4">
                        <input type="text" name="lokasi_spesimen" value="<?= $hpa['lokasi_spesimen'] ?? '' ?>" class="form-control form-control-user">
                    </div>

                    <label class="col-sm-2 col-form-label">Tanggal Hasil</label>
                    <div class="col-sm-4">
                        <input type="date" name="tanggal_hasil" value="<?= $hpa['tanggal_hasil'] ?? '' ?>" class="form-control form-control-user">
                    </div>
                </div>

                <?= $this->include('templates/exam/permintaan'); ?>
                <?= $this->include('templates/exam/riwayat'); ?>

                <!-- Kolom Foto Makroskopis -->
                <div class="form-group row">
                    <label class="col-sm-2 col-form-label">Foto Makroskopis</label>
                    <div class="col-sm-6">
                        <h6 class="mt-4">Daftar Foto Makroskopis:</h6>
                        <div class="row mt-3">
                            <?php if (!empty($foto)) : ?>
                                <?php foreach ($foto as $f) : ?>
                                    <div class="col-md-4 mb-3">
                                        <div class="card shadow-sm">
                                            <div class="image-wrapper">
                                                <img
                                                    src="<?= base_url('uploads/hpa/foto/' . $f['nama_file']) ?>"
                                                    class="card-img-top uniform-img foto-thumbnail"
                                                    alt="Foto Makroskopis">
                                            </div>
                                            <div class="card-body">
                                                <!-- INPUT KETERANGAN (EDIT LANGSUNG) -->
                                                <input type="text"
                                                    class="form-control mb-2 keterangan-input"
                                                    data-id="<?= $f['id_foto_makroskopis'] ?>"
                                                    value="<?= esc($f['keterangan'] ?? '') ?>">
                                                <div class="d-flex justify-content-between">
                                                    <!-- HAPUS -->
                                                    <a href="<?= base_url('FotoMakroskopis/delete/' . $f['id_foto_makroskopis']) ?>"
                                                        class="btn btn-danger btn-sm"
                                                        onclick="return confirm('Hapus foto ini?')">
                                                        <i class="fas fa-trash"></i> Hapus
                                                    </a>
                                                    <!-- SIMPAN KETERANGAN -->
                                                    <button type="button"
                                                        class="btn btn-success btn-sm btn-update-keterangan"
                                                        data-id="<?= $f['id_foto_makroskopis'] ?>">
                                                        <i class="fas fa-save"></i> Simpan
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            <?php else : ?>
                                <div class="col-12">
                                    <p class="text-muted">Belum ada foto makroskopis.</p>
                                </div>
                            <?php endif; ?>
                        </div>
                        <hr>
                        <!-- Input file -->
                        <input
                            type="file"
                            name="foto_makroskopis_hpa"
                            class="form-control">
                        <!-- Input keterangan -->
                        <label class="mt-3">Keterangan Foto Makroskopis</label>
                        <input
                            type="text"
                            name="keterangan_foto_makroskopis"
                            class="form-control">
                        <!-- Tombol Upload -->
                        <button
                            type="submit"
                            class="btn btn-primary mt-3 btn-upload"
                            formaction="<?= base_url('FotoMakroskopis/upload/' . $hpa['id_hpa']) ?>">
                            <i class="fas fa-cloud-upload-alt"></i> Upload Foto
                        </button>
                    </div>
                </div>
                <!-- Kolom Gambar Makroskopis -->
                <div class="form-group row">
                    <label class="col-sm-2 col-form-label">Gambar Makroskopis</label>
                    <div class="col-sm-6">
                        <h6 class="mt-4">Daftar Semua Gambar:</h6>
                        <div class="row mt-3">
                            <?php if (!empty($gambar)): ?>
                                <?php foreach ($gambar as $g): ?>
                                    <div class="col-md-4 mb-3">
                                        <div class="card shadow-sm">
                                            <!-- Gambar -->
                                            <div class="image-wrapper text-center">
                                                <img src="<?= base_url('uploads/hpa/gambar/' . $g['nama_file']) ?>"
                                                    class="card-img-top uniform-img foto-thumbnail"
                                                    alt="Gambar Makroskopis"
                                                    style="object-fit:cover;height:200px;">
                                            </div>
                                            <div class="card-body">
                                                <!-- INPUT KETERANGAN -->
                                                <input type="text"
                                                    class="form-control mb-2 keterangan-gambar-input"
                                                    data-id="<?= $g['id_gambar'] ?>"
                                                    value="<?= esc($g['keterangan']) ?>">
                                                <!-- HAPUS -->
                                                <a href="<?= base_url('Gambar/Delete/' . $g['id_gambar']) ?>"
                                                    class="btn btn-danger btn-sm"
                                                    onclick="return confirm('Hapus gambar ini?')">
                                                    <i class="fas fa-trash"></i> Hapus
                                                </a>
                                                <!-- SIMPAN KETERANGAN -->
                                                <button type="button"
                                                    class="btn btn-success btn-sm btn-update-keterangan-gambar float-right"
                                                    data-id="<?= $g['id_gambar'] ?>">
                                                    <i class="fas fa-save"></i> Simpan
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <div class="col-12">
                                    <p class="text-muted">Belum ada gambar makroskopis.</p>
                                </div>
                            <?php endif; ?>
                        </div>
                        <hr>
                        <!-- Input File -->
                        <input type="file"
                            name="gambar_makroskopis_hpa"
                            id="gambar_makroskopis_hpa"
                            class="form-control form-control-user">
                        <!-- Input Keterangan -->
                        <label class="mt-3">Keterangan Gambar Makroskopis</label>
                        <input type="text"
                            class="form-control"
                            name="keterangan_gambar_makroskopis"
                            id="keterangan_gambar_makroskopis">
                        <!-- Tombol Upload -->
                        <button type="submit"
                            class="btn btn-primary mt-3 btn-upload"
                            formaction="<?= base_url('Gambar/Upload/' . $hpa['id_hpa']) ?>">
                            <i class="fas fa-cloud-upload-alt"></i> Upload Gambar
                        </button>
                    </div>
                </div>

                <!-- Kolom Makroskopis -->
                <div class="form-group row">
                    <label class="col-sm-2 col-form-label">Makroskopis</label>
                    <div class="col-sm-10">
                        <textarea class="form-control summernote" name="makroskopis_hpa" id="makroskopis_hpa"><?= $hpa['makroskopis_hpa'] ?? '' ?></textarea>
                    </div>
                </div>

                <div class="form-group row">
                    <label class="col-sm-2 col-form-label" for="jumlah_slide">Jumlah Slide</label>
                    <div class="col-sm-2">
                        <input type="number" name="jumlah_slide" id="jumlah_slide"
                            class="form-control form-control-sm jumlah-slide-input"
                            data-id="<?= $hpa['id_hpa']; ?>"
                            value="<?= $hpa['jumlah_slide']; ?>"
                            min="0" step="1" style="width:100px;">
                    </div>
                </div>

                <!-- Kolom Foto Mikroskopis -->
                <div class="form-group row">
                    <label class="col-sm-2 col-form-label font-weight-bold text-primary">
                        <i class="fas fa-microscope mr-1"></i> Foto Mikroskopis
                    </label>
                    <div class="col-sm-6">
                        <!-- Wrapper Highlight murni menggunakan Bootstrap -->
                        <div class="p-3 bg-light border border-primary rounded shadow-sm">

                            <!-- Header & Badge -->
                            <div class="d-flex justify-content-between align-items-center border-bottom pb-2 mb-3">
                                <h6 class="m-0 font-weight-bold text-primary">Daftar Foto Mikroskopis</h6>
                                <span class="badge badge-primary px-2 py-1">Galeri Mikroskopis</span>
                            </div>

                            <!-- Galeri Foto -->
                            <div class="row">
                                <?php if (!empty($foto_mikroskopis)) : ?>
                                    <?php foreach ($foto_mikroskopis as $f) : ?>
                                        <div class="col-md-4 mb-3">
                                            <div class="card shadow-sm border-primary h-100">
                                                <div class="image-wrapper">
                                                    <img
                                                        src="<?= base_url('uploads/hpa/mikroskopis/' . $f['nama_file']) ?>"
                                                        class="card-img-top uniform-img foto-thumbnail"
                                                        alt="Foto Mikroskopis">
                                                </div>
                                                <div class="card-body p-2">
                                                    <input type="text"
                                                        class="form-control form-control-sm mb-2 keterangan-foto-mikroskopis-input"
                                                        data-id="<?= $f['id_foto_mikroskopis'] ?>"
                                                        value="<?= esc($f['keterangan'] ?? '') ?>"
                                                        placeholder="Keterangan...">
                                                    <div class="d-flex justify-content-between">
                                                        <a href="<?= base_url('hpa/deleteFotoMikroskopis/' . $f['id_foto_mikroskopis']) ?>"
                                                            class="btn btn-danger btn-sm"
                                                            onclick="return confirm('Hapus foto ini?')">
                                                            <i class="fas fa-trash"></i> Hapus
                                                        </a>
                                                        <button type="button"
                                                            class="btn btn-success btn-sm btn-update-keterangan-foto-mikroskopis"
                                                            data-id="<?= $f['id_foto_mikroskopis'] ?>">
                                                            <i class="fas fa-save"></i> Simpan
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    <?php endforeach; ?>
                                <?php else : ?>
                                    <div class="col-12">
                                        <div class="card border-dashed border-secondary bg-white shadow-sm">
                                            <div class="card-body py-4 text-center">
                                                <div class="d-inline-flex align-items-center justify-content-center bg-light border rounded-circle mb-2" style="width: 72px; height: 72px;">
                                                    <i class="fas fa-microscope fa-2x text-muted"></i>
                                                </div>
                                                <div class="font-weight-bold text-dark small">Preview Foto Mikroskopis</div>
                                                <div class="text-muted small mt-1">Belum ada foto mikroskopis yang diunggah.</div>
                                            </div>
                                        </div>
                                    </div>
                                <?php endif; ?>
                            </div>

                            <hr class="my-3">

                            <!-- Form Upload -->
                            <div class="bg-white p-3 rounded border">
                                <label class="font-weight-bold small text-dark mb-1">Upload Foto Baru</label>
                                <input type="file"
                                    name="foto_mikroskopis_hpa"
                                    id="foto_mikroskopis_hpa"
                                    accept="image/jpeg,image/png"
                                    class="form-control-file border p-1 rounded w-100">

                                <label class="mt-3 font-weight-bold small text-dark mb-1">Keterangan Foto Mikroskopis</label>
                                <input type="text"
                                    name="keterangan_foto_mikroskopis"
                                    class="form-control form-control-sm"
                                    placeholder="Masukkan keterangan gambar...">

                                <button type="submit"
                                    class="btn btn-primary btn-sm mt-3 btn-upload"
                                    formaction="<?= base_url('hpa/uploadFotoMikroskopis/' . $hpa['id_hpa']); ?>">
                                    <i class="fas fa-cloud-upload-alt mr-1"></i> Upload Foto
                                </button>
                            </div>

                        </div>
                    </div>
                </div>

                <!-- Kolom Mikroskopis -->
                <div class="form-group row mt-4">
                    <label class="col-sm-2 col-form-label">Mikroskopis</label>
                    <div class="col-sm-10">
                        <textarea class="form-control summernote" name="mikroskopis_hpa" id="mikroskopis_hpa"><?= $hpa['mikroskopis_hpa'] ?? '' ?></textarea>
                    </div>
                </div>

                <!-- Kolom Hasil HPA dan Dokter -->
                <div class="form-group row">
                    <label class="col-sm-2 col-form-label">Hasil Kesimpulan</label>
                    <div class="col-sm-4">
                        <textarea class="form-control summernote" name="hasil_hpa" id="hasil_hpa">
                            <?= $hpa['hasil_hpa'] ?? '' ?>
                        </textarea>
                    </div>
                </div>

                <div class="form-group row">
                    <label class="col-sm-2 col-form-label" for="jumlah_slide">ICD-O</label>
                    <div class="col-sm-2">
                        <div class="form-group">
                            <label for="topografi">Topografi ICD-O</label>
                            <input type="text"
                                name="topografi_hpa"
                                id="topografi"
                                class="form-control"
                                placeholder="Cari topografi ICD-O"
                                value="<?= esc($hpa['topografi_hpa'] ?? '') ?>"
                                autocomplete="off">
                            <ul id="topografi-list" class="list-group" style="position: absolute; z-index: 1000; width: 100%; display: none;"></ul>
                        </div>
                    </div>
                    <div class="col-sm-2">
                        <div class="form-group">
                            <label for="morfologi">Morfologi ICD-O</label>
                            <input type="text"
                                name="morfologi_hpa"
                                id="morfologi"
                                class="form-control"
                                placeholder="Cari morfologi ICD-O"
                                value="<?= esc($hpa['morfologi_hpa'] ?? '') ?>"
                                autocomplete="off">
                            <ul id="morfologi-list" class="list-group" style="position: absolute; z-index: 1000; width: 100%; display: none;"></ul>
                        </div>
                    </div>
                </div>

                <div class="form-group row">
                    <label class="col-sm-2 col-form-label" for="jumlah_slide">Dokter yang membaca</label>
                    <div class="col-sm-4">
                        <select class="form-control" id="id_user_dokter_pembacaan_hpa" name="id_user_dokter_pembacaan_hpa">
                            <option value="" <?= empty($pemotongan_hpa['id_user_dokter_pemotongan_hpa']) ? 'selected' : '' ?>>-- Pilih Dokter --</option>
                            <?php foreach ($users as $user): ?>
                                <?php if ($user['status_user'] === 'Dokter'): ?>
                                    <option value="<?= $user['id_user'] ?>"
                                        <?= isset($pemotongan_hpa['id_user_dokter_pemotongan_hpa']) && $user['id_user'] == $pemotongan_hpa['id_user_dokter_pemotongan_hpa'] ? 'selected' : '' ?>>
                                        <?= $user['nama_user'] ?>
                                    </option>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="form-group row">
                    <label class="col-sm-2 col-form-label" for="jumlah_slide">Potong ulang</label>
                    <div class="col-sm-2">
                        <label class="col-form-label" for="PUG">Potong ulang Gross (PUG)</label>
                        <?php
                        $options = ['0', '1', '2', '3'];
                        $pugValue = isset($hpa['PUG']) ? (string)$hpa['PUG'] : '';
                        ?>
                        <select class="form-control" id="PUG" name="PUG" onchange="handlePugChange(this)">
                            <?php foreach ($options as $opt): ?>
                                <option value="<?= $opt ?>" <?= ($pugValue === $opt) ? 'selected' : '' ?>><?= $opt ?></option>
                            <?php endforeach; ?>
                            <option value="lainnya" <?= (!in_array($pugValue, $options) && $pugValue !== '') ? 'selected' : '' ?>>Lainnya</option>
                        </select>
                        <input
                            type="text"
                            class="form-control mt-2 <?= (!in_array($pugValue, $options) && $pugValue !== '') ? '' : 'd-none' ?>"
                            id="pug_custom"
                            name="pug_custom"
                            placeholder="Masukkan nilai PUG lainnya"
                            value="<?= (!in_array($pugValue, $options) && $pugValue !== '') ? esc($pugValue) : '' ?>">
                    </div>
                    <div class="col-sm-2">
                        <label class="col-form-label" for="PUB">Potong ulang Block (PUB)</label>
                        <?php
                        $pubValue = isset($hpa['PUB']) ? (string)$hpa['PUB'] : '';
                        ?>
                        <select class="form-control" id="PUB" name="PUB" onchange="handlePUBChange(this)">
                            <?php foreach ($options as $opt): ?>
                                <option value="<?= $opt ?>" <?= ($pubValue === $opt) ? 'selected' : '' ?>><?= $opt ?></option>
                            <?php endforeach; ?>
                            <option value="lainnya" <?= (!in_array($pubValue, $options) && $pubValue !== '') ? 'selected' : '' ?>>Lainnya</option>
                        </select>
                        <input
                            type="text"
                            class="form-control mt-2 <?= (!in_array($pubValue, $options) && $pubValue !== '') ? '' : 'd-none' ?>"
                            id="PUB_custom"
                            name="PUB_custom"
                            placeholder="Masukkan nilai PUB lainnya"
                            value="<?= (!in_array($pubValue, $options) && $pubValue !== '') ? esc($pubValue) : '' ?>">
                    </div>
                </div>

                <script>
                    function handlePugChange(select) {
                        if ($(select).val() === 'lainnya') {
                            $('#pug_custom').removeClass('d-none');
                        } else {
                            $('#pug_custom').addClass('d-none').val('');
                        }
                    }

                    function handlePUBChange(select) {
                        if ($(select).val() === 'lainnya') {
                            $('#PUB_custom').removeClass('d-none');
                        } else {
                            $('#PUB_custom').addClass('d-none').val('');
                        }
                    }
                </script>

                <div class="form-group row">
                    <label class="col-sm-2 col-form-label">Mutu HPA</label>
                    <div class="col-sm-4">
                        <div class="form-check">
                            <input type="checkbox" id="checkAll_<?= $mutu_hpa['id_mutu_hpa']; ?>" class="form-check-input">
                            <label class="form-check-label" for="checkAll_<?= $mutu_hpa['id_mutu_hpa']; ?>">
                                <b>Pilih Semua</b>
                            </label>
                        </div>
                        <div class="form-check">
                            <input type="checkbox"
                                name="indikator_4"
                                value="10"
                                id="indikator_4_<?= $mutu_hpa['id_mutu_hpa']; ?>"
                                class="form-check-input child-checkbox"
                                <?= ($mutu_hpa['indikator_4'] !== "0") ? 'checked' : ''; ?>>
                            <label class="form-check-label" for="indikator_4_<?= $mutu_hpa['id_mutu_hpa']; ?>">
                                Jaringan terfiksasi merata?
                            </label>
                        </div>
                        <div class="form-check">
                            <input type="checkbox"
                                name="indikator_5"
                                value="10"
                                id="indikator_5_<?= $mutu_hpa['id_mutu_hpa']; ?>"
                                class="form-check-input child-checkbox"
                                <?= ($mutu_hpa['indikator_5'] !== "0") ? 'checked' : ''; ?>>
                            <label class="form-check-label" for="indikator_5_<?= $mutu_hpa['id_mutu_hpa']; ?>">
                                Potongan tipis dan merata?
                            </label>
                        </div>
                        <div class="form-check">
                            <input type="checkbox"
                                name="indikator_6"
                                value="10"
                                id="indikator_6_<?= $mutu_hpa['id_mutu_hpa']; ?>"
                                class="form-check-input child-checkbox"
                                <?= ($mutu_hpa['indikator_6'] !== "0") ? 'checked' : ''; ?>>
                            <label class="form-check-label" for="indikator_6_<?= $mutu_hpa['id_mutu_hpa']; ?>">
                                Sediaan tanpa lipatan?
                            </label>
                        </div>
                        <div class="form-check">
                            <input type="checkbox"
                                name="indikator_7"
                                value="10"
                                id="indikator_7_<?= $mutu_hpa['id_mutu_hpa']; ?>"
                                class="form-check-input child-checkbox"
                                <?= ($mutu_hpa['indikator_7'] !== "0") ? 'checked' : ''; ?>>
                            <label class="form-check-label" for="indikator_7_<?= $mutu_hpa['id_mutu_hpa']; ?>">
                                Sediaan tanpa goresan mata pisau?
                            </label>
                        </div>
                        <div class="form-check">
                            <input type="checkbox"
                                name="indikator_8"
                                value="10"
                                id="indikator_8_<?= $mutu_hpa['id_mutu_hpa']; ?>"
                                class="form-check-input child-checkbox"
                                <?= ($mutu_hpa['indikator_8'] !== "0") ? 'checked' : ''; ?>>
                            <label class="form-check-label" for="indikator_8_<?= $mutu_hpa['id_mutu_hpa']; ?>">
                                Kontras warna sediaan cukup jelas?
                            </label>
                        </div>
                        <div class="form-check">
                            <input type="checkbox"
                                name="indikator_9"
                                value="10"
                                id="indikator_9_<?= $mutu_hpa['id_mutu_hpa']; ?>"
                                class="form-check-input child-checkbox"
                                <?= ($mutu_hpa['indikator_9'] !== "0") ? 'checked' : ''; ?>>
                            <label class="form-check-label" for="indikator_9_<?= $mutu_hpa['id_mutu_hpa']; ?>">
                                Sediaan tanpa gelembung udara?
                            </label>
                        </div>
                        <div class="form-check">
                            <input type="checkbox"
                                name="indikator_10"
                                value="10"
                                id="indikator_10_<?= $mutu_hpa['id_mutu_hpa']; ?>"
                                class="form-check-input child-checkbox"
                                <?= ($mutu_hpa['indikator_10'] !== "0") ? 'checked' : ''; ?>>
                            <label class="form-check-label" for="indikator_10_<?= $mutu_hpa['id_mutu_hpa']; ?>">
                                Sediaan tanpa bercak jari?
                            </label>
                        </div>

                        <script>
                            document.addEventListener('DOMContentLoaded', function() {
                                const checkAll = document.getElementById('checkAll_<?= $mutu_hpa['id_mutu_hpa']; ?>');
                                const checkboxes = document.querySelectorAll('.child-checkbox');

                                // Ketika "Pilih Semua" dicentang/ditandai
                                checkAll.addEventListener('change', function() {
                                    checkboxes.forEach(checkbox => {
                                        checkbox.checked = checkAll.checked; // Semua checkbox mengikuti status "Pilih Semua"
                                    });
                                });

                                // Update status "Pilih Semua" berdasarkan checkbox lainnya
                                checkboxes.forEach(checkbox => {
                                    checkbox.addEventListener('change', function() {
                                        checkAll.checked = Array.from(checkboxes).every(checkbox => checkbox.checked);
                                    });
                                });

                                // Cek apakah semua checkbox sudah dicentang, lalu centang "Pilih Semua" jika iya
                                checkAll.checked = Array.from(checkboxes).every(checkbox => checkbox.checked);
                            });
                        </script>

                    </div>
                </div>

                <!-- Tombol Simpan -->
                <div class="form-group row">
                    <div class="col-sm-4 text-center mb-3">
                        <button type="submit"
                            class="btn btn-success btn-user w-100"
                            formaction="<?= base_url('hpa/update/' . $hpa['id_hpa']); ?>">
                            Simpan
                        </button>
                    </div>
                    <div class="col-sm-4 text-center">
                        <button type="button" class="btn btn-info btn-user w-100" onclick="cetakProses()">
                            <i class="fas fa-print"></i> Cetak
                        </button>
                    </div>
                    <div class="col-sm-4 text-center">
                        <button type="button" class="btn btn-secondary btn-user w-100" onclick="cetakPermintaanDanProses()">
                            <i class="fas fa-print"></i> Cetak Permintaan &amp; Proses
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- CSS CARD FOTO & GAMBAR SERAGAM -->
<style>
    .image-wrapper {
        width: 100%;
        height: 180px;
        /* Tinggi seragam */
        overflow: hidden;
        border-bottom: 1px solid #eee;
    }

    .uniform-img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        /* Proporsional memenuhi area */
        object-position: center;
    }
</style>
<!-- JavaScript Upload + Overlay -->
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const form = document.getElementById("form-hpa");
        const loadingOverlay = document.getElementById("loading-overlay");

        // Semua tombol upload (foto & gambar) pakai class ini
        const uploadButtons = document.querySelectorAll(".btn-upload");

        uploadButtons.forEach(function(button) {
            button.addEventListener("click", function(e) {
                e.preventDefault(); // cegah submit default

                // Tampilkan overlay loading
                if (loadingOverlay) {
                    loadingOverlay.classList.remove("d-none");
                }

                // Set action form sesuai formaction pada tombol
                form.action = this.getAttribute("formaction");
                form.submit();
            });
        });
    });

    // Tambahkan CSS untuk overlay dan spinner
    const style = document.createElement("style");
    style.innerHTML = `
                #loading-overlay {
                    position: fixed;
                    top: 0;
                    left: 0;
                    width: 100%;
                    height: 100%;
                    background: rgba(0, 0, 0, 0.5);
                    z-index: 9999;
                    display: flex;
                    justify-content: center;
                    align-items: center;
                    flex-direction: column;
                }
                .spinner {
                    width: 60px;
                    height: 60px;
                    border: 8px solid #f3f3f3;
                    border-top: 8px solid #3498db;
                    border-radius: 50%;
                    animation: spin 1s linear infinite;
                }
                .loading-text {
                    color: white;
                    margin-top: 10px;
                    font-size: 18px;
                    font-weight: bold;
                }
                @keyframes spin {
                    0% { transform: rotate(0deg); }
                    100% { transform: rotate(360deg); }
                }
                `;
    document.head.appendChild(style);
</script>
<script>
    $(function() {
        function setupAutocomplete(inputSelector, listSelector, url) {
            const $input = $(inputSelector);
            const $list = $(listSelector);

            $input.on('input', function() {
                const query = $(this).val().trim();
                if (query.length < 1) {
                    $list.empty().hide();
                    return;
                }

                $.ajax({
                    url: url,
                    data: {
                        q: query
                    },
                    dataType: 'json',
                    success: function(data) {
                        $list.empty();
                        if (data.length > 0) {
                            data.forEach(function(item) {
                                $('<li>')
                                    .addClass('list-group-item list-group-item-action')
                                    .attr('data-id', item.id)
                                    .text(item.text)
                                    .appendTo($list);
                            });
                            $list.show();
                        } else {
                            $list.hide();
                        }
                    }
                });
            });

            $list.on('click', 'li', function() {
                $input.val($(this).text());
                $input.data('selected-id', $(this).data('id'));
                $list.hide();
            });

            $(document).on('click', function(e) {
                if (!$(e.target).closest('.form-group').length) {
                    $list.hide();
                }
            });
        }

        setupAutocomplete('#topografi', '#topografi-list', '<?= base_url("icdo-topografi/search") ?>');
        setupAutocomplete('#morfologi', '#morfologi-list', '<?= base_url("icdo-morfologi/search") ?>');
    });
</script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        document.querySelectorAll(".btn-update-keterangan-foto-mikroskopis").forEach(btn => {
            btn.addEventListener("click", function() {
                const id = this.dataset.id;
                const input = document.querySelector(
                    '.keterangan-foto-mikroskopis-input[data-id="' + id + '"]'
                );
                if (!input) {
                    alert("Input keterangan tidak ditemukan");
                    return;
                }
                fetch("<?= base_url('hpa/updateKeteranganFotoMikroskopis/') ?>" + id, {
                        method: "POST",
                        headers: {
                            "Content-Type": "application/x-www-form-urlencoded",
                            "X-Requested-With": "XMLHttpRequest"
                        },
                        body: new URLSearchParams({
                            keterangan: input.value,
                            "<?= csrf_token() ?>": "<?= csrf_hash() ?>"
                        })
                    })
                    .then(res => res.json())
                    .then(res => {
                        if (res.status === "success") {
                            alert("Keterangan foto mikroskopis berhasil disimpan");
                        } else {
                            alert(res.message ?? "Gagal menyimpan keterangan");
                        }
                    })
                    .catch(err => {
                        console.error(err);
                        alert("Terjadi kesalahan server");
                    });
            });
        });
    });
</script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        document.querySelectorAll(".btn-update-keterangan").forEach(btn => {
            btn.addEventListener("click", function() {
                const id = this.dataset.id;
                const input = document.querySelector(
                    '.keterangan-input[data-id="' + id + '"]'
                );
                if (!input) {
                    alert("Input tidak ditemukan");
                    return;
                }
                fetch("<?= base_url('FotoMakroskopis/update/') ?>" + id, {
                        method: "POST",
                        headers: {
                            "Content-Type": "application/x-www-form-urlencoded",
                            "X-Requested-With": "XMLHttpRequest"
                        },
                        body: new URLSearchParams({
                            keterangan: input.value,
                            "<?= csrf_token() ?>": "<?= csrf_hash() ?>"
                        })
                    })
                    .then(res => res.json())
                    .then(res => {
                        if (res.status === "success") {
                            alert("Keterangan berhasil disimpan");
                        } else {
                            alert(res.message ?? "Gagal menyimpan");
                        }
                    })
                    .catch(err => {
                        console.error(err);
                        alert("Terjadi kesalahan server");
                    });
            });
        });
    });
</script>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        document.querySelectorAll(".btn-update-keterangan-gambar").forEach(button => {
            button.addEventListener("click", function() {
                const id = this.dataset.id;
                const input = document.querySelector(
                    '.keterangan-gambar-input[data-id="' + id + '"]'
                );
                if (!input) {
                    alert("Input keterangan tidak ditemukan");
                    return;
                }
                fetch("<?= base_url('Gambar/update/') ?>" + id, {
                        method: "POST",
                        headers: {
                            "Content-Type": "application/x-www-form-urlencoded",
                            "X-Requested-With": "XMLHttpRequest"
                        },
                        body: new URLSearchParams({
                            keterangan: input.value,
                            "<?= csrf_token() ?>": "<?= csrf_hash() ?>"
                        })
                    })
                    .then(response => response.json())
                    .then(result => {
                        if (result.status === "success") {
                            alert("Keterangan gambar berhasil disimpan");
                        } else {
                            alert(result.message ?? "Gagal menyimpan keterangan");
                        }
                    })
                    .catch(error => {
                        console.error(error);
                        alert("Terjadi kesalahan server");
                    });
            });
        });
    });
</script>
<!-- Modal untuk Menampilkan Gambar yang Diperbesar -->
<div class="modal fade" id="fotoModal" tabindex="-1" aria-labelledby="fotoModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="fotoModalLabel">Preview Gambar</h5>
                <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body text-center">
                <img src="" class="img-fluid" id="fotoZoom" alt="Preview Gambar">
            </div>
        </div>
    </div>
</div>
<script>
    document.addEventListener("DOMContentLoaded", function() {
        const thumbnails = document.querySelectorAll(".foto-thumbnail");
        const fotoZoom = document.getElementById("fotoZoom");

        thumbnails.forEach(function(img) {
            img.addEventListener("click", function() {
                const src = this.getAttribute("src");
                fotoZoom.setAttribute("src", src);
                $('#fotoModal').modal('show');
            });
        });
    });
</script>

<?= $this->include('templates/notifikasi') ?>
<?= $this->include('templates/hpa/footer_edit'); ?>
<?= $this->include('templates/hpa/cetak_proses'); ?>

<script>
    $(document).ready(function() {
        $(".jumlah-slide-input").on("change", function() {
            let input = $(this);
            let id_hpa = input.data("id");
            let jumlah_slide = input.val();

            $.ajax({
                url: "<?= base_url('hpa/update_jumlah_slide'); ?>",
                type: "POST",
                data: {
                    id_hpa: id_hpa,
                    jumlah_slide: jumlah_slide,
                    <?= csrf_token() ?>: "<?= csrf_hash() ?>" // CSRF protection
                },
                dataType: "json",
                success: function(res) {
                    if (res.status === "success") {
                        console.log("Jumlah slide berhasil diperbarui");

                        // Update tombol cetak di baris yang sama
                        let btnCetak = input.closest("tr").find(".btn-cetak-stiker");
                        if (btnCetak.length) {
                            btnCetak.data("slide", jumlah_slide);
                        }
                    } else {
                        alert("Gagal memperbarui jumlah slide!");
                    }
                },
                error: function(xhr, status, error) {
                    alert("Terjadi kesalahan: " + error);
                }
            });
        });
    });
</script>