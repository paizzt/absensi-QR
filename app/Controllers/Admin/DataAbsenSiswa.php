<?php

namespace App\Controllers\Admin;

use App\Models\KelasModel;
use App\Models\SiswaModel;
use App\Controllers\BaseController;
use App\Models\KehadiranModel;
use App\Models\PresensiSiswaModel;
use App\Models\SekolahModel; // <-- Tambahan: Memanggil model Sekolah
use CodeIgniter\I18n\Time;

class DataAbsenSiswa extends BaseController
{
   protected KelasModel $kelasModel;
   protected SiswaModel $siswaModel;
   protected KehadiranModel $kehadiranModel;
   protected PresensiSiswaModel $presensiSiswa;
   protected SekolahModel $sekolahModel; // <-- Tambahan

   protected string $currentDate;

   public function __construct()
   {
      $this->currentDate = Time::today()->toDateString();
      $this->siswaModel = new SiswaModel();
      $this->kehadiranModel = new KehadiranModel();
      $this->kelasModel = new KelasModel();
      $this->presensiSiswa = new PresensiSiswaModel();
      $this->sekolahModel = new SekolahModel(); // <-- Inisialisasi SekolahModel
   }

   public function index()
   {
      $kelas = $this->kelasModel->getDataKelas();

      // <-- PENYEMPURNAAN SUPERADMIN: Tambahkan label nama sekolah di dropdown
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
      }

      $data = [
         'title' => 'Data Absen Siswa',
         'ctx' => 'absen-siswa',
         'kelas' => $kelas
      ];

      return view('admin/absen/absen-siswa', $data);
   }

   public function ambilDataSiswa()
   {
      // ambil variabel POST
      $kelas = $this->request->getVar('kelas');
      $idKelas = $this->request->getVar('id_kelas');
      $tanggal = $this->request->getVar('tanggal');

      $lewat = Time::parse($tanggal)->isAfter(Time::today());

      $result = $this->presensiSiswa->getPresensiByKelasTanggal($idKelas, $tanggal);

      $data = [
         'kelas' => $kelas,
         'data' => $result,
         'listKehadiran' => $this->kehadiranModel->getAllKehadiran(),
         'lewat' => $lewat
      ];

      // Jika file view aslinya bernama list-absen-siswa, biarkan ini.
      return view('admin/absen/list-absen-siswa', $data);
   }

   public function ambilKehadiran()
   {
      $idPresensi = $this->request->getVar('id_presensi');
      $idSiswa = $this->request->getVar('id_siswa');

      $data = [
         'presensi' => $this->presensiSiswa->getPresensiById($idPresensi),
         'listKehadiran' => $this->kehadiranModel->getAllKehadiran(),
         'data' => $this->siswaModel->getSiswaById($idSiswa)
      ];

      return view('admin/absen/ubah-kehadiran-modal', $data);
   }

   public function ubahKehadiran()
   {
      // ambil variabel POST
      $idKehadiran = $this->request->getVar('id_kehadiran');
      $idSiswa = $this->request->getVar('id_siswa');
      $idKelas = $this->request->getVar('id_kelas');
      $tanggal = $this->request->getVar('tanggal');
      $jamMasuk = $this->request->getVar('jam_masuk');
      $jamKeluar = $this->request->getVar('jam_keluar');
      $keterangan = $this->request->getVar('keterangan');

      $cek = $this->presensiSiswa->cekAbsen($idSiswa, $tanggal);

      $result = $this->presensiSiswa->updatePresensi(
         $cek == false ? NULL : $cek,
         $idSiswa,
         $idKelas,
         $tanggal,
         $idKehadiran,
         $jamMasuk ?? NULL,
         $jamKeluar ?? NULL,
         $keterangan
      );

      $response['nama_siswa'] = $this->siswaModel->getSiswaById($idSiswa)['nama_siswa'];

      if ($result) {
         $response['status'] = TRUE;
      } else {
         $response['status'] = FALSE;
      }

      return $this->response->setJSON($response);
   }
}