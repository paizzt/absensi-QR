<?php

namespace App\Models;

use CodeIgniter\Model;

class GuruModel extends Model
{
   protected $allowedFields = [
      'nuptk',
      'nama_guru',
      'jenis_kelamin',
      'alamat',
      'no_hp',
      'unique_code',
      'rfid_code',
      'id_sekolah' // <-- Tambahan: Mengizinkan id_sekolah disimpan ke database
   ];

   protected $table = 'tb_guru';

   protected $primaryKey = 'id_guru';

   public function cekGuru(string $unique_code)
   {
      return $this->where(['unique_code' => $unique_code])
         ->orWhere(['rfid_code' => $unique_code])
         ->first();
   }

   public function getAllGuru()
   {
      // <-- FILTER MULTI-TENANT: Hanya tampilkan guru di sekolah petugas yang login
      $user = function_exists('user') ? user() : null;
      if ($user && $user->is_superadmin != 1 && !empty($user->id_sekolah)) {
         $this->where('tb_guru.id_sekolah', $user->id_sekolah);
      }

      return $this->orderBy('nama_guru')->findAll();
   }

   public function getGuruById($id)
   {
      return $this->where([$this->primaryKey => $id])->first();
   }

   public function createGuru($nuptk, $nama, $jenisKelamin, $alamat, $noHp, $rfid = null, $idSekolah = null)
   {
      // <-- OTOMATISASI: Ambil id_sekolah dari akun petugas yang sedang login
      $user = function_exists('user') ? user() : null;
      if ($idSekolah === null && $user) {
         $idSekolah = $user->id_sekolah;
      }

      return $this->save([
         'nuptk' => $nuptk,
         'nama_guru' => $nama,
         'jenis_kelamin' => $jenisKelamin,
         'alamat' => $alamat,
         'no_hp' => $noHp,
         'unique_code' => sha1($nama . md5($nuptk . $nama . $noHp)) . substr(sha1($nuptk . rand(0, 100)), 0, 24),
         'rfid_code' => $rfid,
         'id_sekolah' => $idSekolah // <-- Simpan ke database
      ]);
   }

   public function updateGuru($id, $nuptk, $nama, $jenisKelamin, $alamat, $noHp, $rfid = null, $idSekolah = null)
   {
      $data = [
         $this->primaryKey => $id,
         'nuptk' => $nuptk,
         'nama_guru' => $nama,
         'jenis_kelamin' => $jenisKelamin,
         'alamat' => $alamat,
         'no_hp' => $noHp,
         'rfid_code' => $rfid,
      ];

      // Update id_sekolah jika dikirimkan (Berguna jika Superadmin mengubah data)
      if ($idSekolah !== null) {
         $data['id_sekolah'] = $idSekolah;
      }

      return $this->save($data);
   }

   //generate CSV object
   public function generateCSVObject($filePath)
   {
      $array = array();
      $fields = array();
      $txtName = uniqid() . '.txt';
      $i = 0;
      $handle = fopen($filePath, 'r');
      if ($handle) {
         while (($row = fgetcsv($handle)) !== false) {
            if (empty($fields)) {
               $fields = $row;
               // Remove BOM from the first element if present
               if (isset($fields[0])) {
                  $fields[0] = preg_replace('/[\x00-\x1F\x80-\xFF]/', '', $fields[0]);
               }
               // Trim all fields
               $fields = array_map('trim', $fields);
               continue;
            }
            foreach ($row as $k => $value) {
               if (isset($fields[$k])) {
                  $array[$i][$fields[$k]] = trim($value);
               }
            }
            $i++;
         }
         if (!feof($handle)) {
            return false;
         }
         fclose($handle);
         if (!empty($array)) {
            $txtFile = fopen(FCPATH . 'uploads/tmp/' . $txtName, 'w');
            fwrite($txtFile, serialize($array));
            fclose($txtFile);
            $obj = new \stdClass();
            $obj->numberOfItems = countItems($array);
            $obj->txtFileName = $txtName;
            @unlink($filePath);
            return $obj;
         }
      }
      return false;
   }

   //import csv item
   public function importCSVItem($txtFileName, $index)
   {
      $filePath = FCPATH . 'uploads/tmp/' . $txtFileName;
      $file = fopen($filePath, 'r');
      $content = fread($file, filesize($filePath));
      $array = @unserialize($content);
      if (!empty($array)) {
         $i = 1;
         foreach ($array as $item) {
            if ($i == $index) {
               $nuptk = getCSVInputValue($item, 'nuptk');
               $nama = getCSVInputValue($item, 'nama_guru');
               $noHp = getCSVInputValue($item, 'no_hp');

               $data = array();
               $data['nuptk'] = $nuptk;
               $data['nama_guru'] = $nama;
               $data['jenis_kelamin'] = getCSVInputValue($item, 'jenis_kelamin');
               $data['alamat'] = getCSVInputValue($item, 'alamat');
               $data['no_hp'] = $noHp;
               // Logic from createGuru
               $data['unique_code'] = sha1($nama . md5($nuptk . $nama . $noHp)) . substr(sha1($nuptk . rand(0, 100)), 0, 24);

               // <-- OTOMATISASI MULTI-TENANT UNTUK IMPORT CSV -->
               $user = function_exists('user') ? user() : null;
               if ($user && $user->is_superadmin != 1 && !empty($user->id_sekolah)) {
                  $data['id_sekolah'] = $user->id_sekolah;
               } else {
                  // Jika Superadmin yang import, cek apakah ada kolom id_sekolah di file CSV
                  $idSekolahCSV = getCSVInputValue($item, 'id_sekolah', 'int');
                  $data['id_sekolah'] = !empty($idSekolahCSV) ? $idSekolahCSV : null;
               }

               $this->insert($data);
               return $data;
            }
            $i++;
         }
      }
   }
}