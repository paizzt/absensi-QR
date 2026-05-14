<?php

namespace App\Controllers\Admin;

use App\Models\GuruModel;
use App\Controllers\BaseController;
use App\Models\KehadiranModel;
use App\Models\PresensiGuruModel;
use App\Models\SekolahModel; // <-- Tambahan: Memanggil model Sekolah
use CodeIgniter\I18n\Time;

class DataAbsenGuru extends BaseController
{
   protected GuruModel $guruModel;

   protected KehadiranModel $kehadiranModel;

   protected PresensiGuruModel $presensiGuruModel;
   
   protected SekolahModel $sekolahModel; // <-- Tambahan

   protected string $currentDate;

   public function __construct()
   {
      $this->currentDate = Time::today()->toDateString();

      $this->guruModel = new GuruModel();

      $this->kehadiranModel = new KehadiranModel();

      $this->presensiGuruModel = new PresensiGuruModel();
      
      $this->sekolahModel = new SekolahModel(); // <-- Inisialisasi SekolahModel
   }

   public function index()
   {
      $data = [
         'title' => 'Data Absen Guru',
         'ctx' => 'absen-guru',
      ];

      return view('admin/absen/absen-guru', $data);
   }

   public function ambilDataGuru()
   {
      // ambil variabel POST
      $tanggal = $this->request->getVar('tanggal');

      $lewat = Time::parse($tanggal)->isAfter(Time::today());

      $result = $this->presensiGuruModel->getPresensiByTanggal($tanggal);

      // <-- PENYEMPURNAAN SUPERADMIN: Tempelkan nama sekolah ke nama guru
      if (is_superadmin()) {
         $semuaSekolah = $this->sekolahModel->findAll();
         $sekolahMap = [];
         
         // Buat mapping ID Sekolah => Nama Sekolah
         foreach ($semuaSekolah as $s) {
            $sekolahMap[$s->id_sekolah] = $s->nama_sekolah;
         }

         // Tempelkan nama sekolah ke nama guru
         foreach ($result as &$r) {
            if (!empty($r['id_sekolah']) && isset($sekolahMap[$r['id_sekolah']])) {
               $r['nama_guru'] = $r['nama_guru'] . ' (' . $sekolahMap[$r['id_sekolah']] . ')';
            }
         }
      }

      $data = [
         'tanggal' => $tanggal,
         'data' => $result,
         'listKehadiran' => $this->kehadiranModel->getAllKehadiran(),
         'lewat' => $lewat
      ];

      return view('admin/absen/list-absen-guru', $data);
   }

   public function ambilKehadiran()
   {
      $idPresensi = $this->request->getVar('id_presensi');
      $idGuru = $this->request->getVar('id_guru');

      $data = [
         'presensi' => $this->presensiGuruModel->getPresensiById($idPresensi),
         'listKehadiran' => $this->kehadiranModel->getAllKehadiran(),
         'data' => $this->guruModel->getGuruById($idGuru)
      ];

      return view('admin/absen/ubah-kehadiran-modal', $data);
   }

   public function ubahKehadiran()
   {
      // ambil variabel POST
      $idKehadiran = $this->request->getVar('id_kehadiran');
      $idGuru = $this->request->getVar('id_guru');
      $tanggal = $this->request->getVar('tanggal');
      $jamMasuk = $this->request->getVar('jam_masuk');
      $jamKeluar = $this->request->getVar('jam_keluar');
      $keterangan = $this->request->getVar('keterangan');

      $cek = $this->presensiGuruModel->cekAbsen($idGuru, $tanggal);

      $result = $this->presensiGuruModel->updatePresensi(
         $cek == false ? NULL : $cek,
         $idGuru,
         $tanggal,
         $idKehadiran,
         $jamMasuk ?? NULL,
         $jamKeluar ?? NULL,
         $keterangan
      );

      $response['nama_guru'] = $this->guruModel->getGuruById($idGuru)['nama_guru'];

      if ($result) {
         $response['status'] = TRUE;
      } else {
         $response['status'] = FALSE;
      }

      return $this->response->setJSON($response);
   }
}