<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddIdSekolahToTables extends Migration
{
    public function up()
    {
        $fields = [
            'id_sekolah' => [
                'type'       => 'INT',
                'constraint' => 11,
                'unsigned'   => true,
                'null'       => true, // Dibuat null dulu agar data lama tidak error
            ],
        ];

        // Menambahkan kolom ke tabel-tabel utama
        $this->forge->addColumn('tb_siswa', $fields);
        $this->forge->addColumn('tb_guru', $fields);
        $this->forge->addColumn('tb_kelas', $fields);
        $this->forge->addColumn('tb_jurusan', $fields);
        $this->forge->addColumn('users', $fields); // Tabel petugas/user
    }

    public function down()
    {
        $this->forge->dropColumn('tb_siswa', 'id_sekolah');
        $this->forge->dropColumn('tb_guru', 'id_sekolah');
        $this->forge->dropColumn('tb_kelas', 'id_sekolah');
        $this->forge->dropColumn('tb_jurusan', 'id_sekolah');
        $this->forge->dropColumn('users', 'id_sekolah');
    }
}