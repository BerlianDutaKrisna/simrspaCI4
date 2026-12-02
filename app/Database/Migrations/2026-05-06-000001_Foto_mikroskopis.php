<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class Foto_mikroskopis extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'id_foto_mikroskopis' => [
                'type'           => 'INT',
                'constraint'     => 11,
                'unsigned'       => true,
                'auto_increment' => true,
            ],
            'id_hpa' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
            ],
            'nama_file' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => false,
            ],
            'keterangan' => [
                'type'       => 'VARCHAR',
                'constraint' => 255,
                'null'       => true,
            ],
            'created_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
            'updated_at' => [
                'type' => 'DATETIME',
                'null' => true,
            ],
        ]);

        $this->forge->addKey('id_foto_mikroskopis', true);
        $this->forge->addForeignKey('id_hpa', 'hpa', 'id_hpa', 'CASCADE', 'CASCADE');
        $this->forge->createTable('foto_mikroskopis');

        $legacyPhotos = $this->db->table('hpa')
            ->select('id_hpa, foto_mikroskopis_hpa AS nama_file')
            ->where('foto_mikroskopis_hpa !=', '')
            ->get()
            ->getResultArray();

        if ($legacyPhotos !== []) {
            $this->db->table('foto_mikroskopis')->insertBatch($legacyPhotos);
        }
    }

    public function down()
    {
        $this->forge->dropTable('foto_mikroskopis');
    }
}
