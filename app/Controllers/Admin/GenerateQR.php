<?php

namespace App\Controllers\Admin;

use App\Controllers\BaseController;

use App\Models\GuruModel;
use App\Models\KelasModel;
use App\Models\SiswaModel;
use App\Models\SekolahModel; // <-- Tambahan: Memanggil model Sekolah

class GenerateQR extends BaseController
{
   protected SiswaModel $siswaModel;
   protected KelasModel $kelasModel;
   protected GuruModel $guruModel;
   protected SekolahModel $sekolahModel; // <-- Tambahan

   public function __construct()
   {
      $this->siswaModel = new SiswaModel();
      $this->kelasModel = new KelasModel();
      $this->guruModel = new GuruModel();
      $this->sekolahModel = new SekolahModel(); // <-- Inisialisasi SekolahModel
   }

   public function index()
   {
      if (!can_view_report()) {
         return redirect()->to('admin');
      }

      $siswa = $this->siswaModel->getAllSiswaWithKelas();
      $kelas = $this->kelasModel->getDataKelas();
      $guru = $this->guruModel->getAllGuru();

      // <-- PENYEMPURNAAN SUPERADMIN: Tambahkan label nama sekolah di dropdown kelas
      if (is_superadmin()) {
         $semuaSekolah = $this->sekolahModel->findAll();
         $sekolahMap = [];
         
         // Buat mapping ID Sekolah => Nama Sekolah
         foreach ($semuaSekolah as $s) {
            $sekolahMap[$s->id_sekolah] = $s->nama_sekolah;
         }

         // Tempelkan nama sekolah ke nama kelas
         foreach ($kelas as &$k) {
            if (!empty($k['id_sekolah']) && isset($sekolahMap[$k['id_sekolah']])) {
               $k['kelas'] = $k['kelas'] . ' (' . $sekolahMap[$k['id_sekolah']] . ')';
            }
         }

         // Opsional: Anda juga bisa menempelkan nama sekolah ke nama guru jika ada dropdown guru
         foreach ($guru as &$g) {
             if (!empty($g['id_sekolah']) && isset($sekolahMap[$g['id_sekolah']])) {
                 $g['nama_guru'] = $g['nama_guru'] . ' (' . $sekolahMap[$g['id_sekolah']] . ')';
             }
         }
      }

      $data = [
         'title' => 'Generate QR Code',
         'ctx' => 'qr',
         'siswa' => $siswa,
         'kelas' => $kelas,
         'guru' => $guru
      ];

      return view('admin/generate-qr/generate-qr', $data);
   }

   public function getSiswaByKelas()
   {
      $idKelas = $this->request->getVar('idKelas');

      $siswa = $this->siswaModel->getSiswaByKelas($idKelas);

      return $this->response->setJSON($siswa);
   }
}