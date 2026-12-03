<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreatePengkajianAwalMedisTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id' => [
                'type'           => 'BIGINT',
                'constraint'     => 20,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            // Relasi kunjungan / registrasi pasien (sesuaikan nama kolom & tipe data dengan tabel induk)
            'no_rawat' => [
                'type'       => 'VARCHAR',
                'constraint' => 30,
                'null'       => false,
            ],
            // Metadata dokter / petugas & waktu pengkajian
            'dokter_id' => [
                'type'       => 'BIGINT',
                'constraint' => 20,
                'unsigned'   => true,
                'null'       => true,
            ],
            'waktu_pengkajian' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            // Data Medis (Anamnesis)
            'keluhan_utama' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'riwayat_penyakit' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'riwayat_pengobatan' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            // Pemeriksaan Fisik (Canvas Anatomi)
            'bg_gender_anatomy' => [
                'type'       => 'ENUM',
                'constraint' => ['L', 'P'],
                'null'       => true,
            ],
            'pemeriksaan_fisik_gambar' => [
                'type' => 'LONGTEXT',
                'null' => true,
            ],
            // Diagnosis, Terapi, Rencana, Catatan
            'diagnosis' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'terapi_tindakan' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'rencana_kerja' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'catatan_penting' => [
                'type' => 'TEXT',
                'null' => true,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            // Aktifkan jika memakai soft delete di Model CI4:
            // 'deleted_at' => [
            //     'type' => 'DATETIME',
            //     'null' => true,
            // ],
        ]);

        $this->forge->addKey('id', true);
        $this->forge->addKey('no_rawat');
        $this->forge->addKey('dokter_id');

        // Jika ingin satu kunjungan hanya punya satu pengkajian awal medis, ganti addKey('no_rawat')
        // dengan addUniqueKey('no_rawat').

        // Jika ingin menambahkan foreign key (pastikan tipe data & tabel referensi sudah sesuai):
        // $this->forge->addForeignKey('dokter_id', 'users', 'id', 'SET NULL', 'SET NULL');

        $this->forge->createTable('pengkajian_awal_medis', true, [
            'ENGINE'  => 'InnoDB',
            'CHARSET' => 'utf8mb4',
            'COLLATE' => 'utf8mb4_general_ci',
        ]);
    }

    public function down()
    {
        $this->forge->dropTable('pengkajian_awal_medis', true);
    }
}