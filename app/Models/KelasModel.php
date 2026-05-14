<?php

namespace App\Models;

use CodeIgniter\Model;

class KelasModel extends BaseModel
{
    protected $builder;

    public function __construct()
    {
        parent::__construct();
        $this->builder = $this->db->table('tb_kelas');
    }

    //input values
    public function inputValues()
    {
        return [
            'tingkat' => inputPost('tingkat'),
            'id_jurusan' => inputPost('id_jurusan'),
            'index_kelas' => inputPost('index_kelas'),
            'id_wali_kelas' => inputPost('id_wali_kelas'),
        ];
    }

    public function addKelas()
    {
        $data = $this->inputValues();
        
        // <-- OTOMATISASI MULTI-TENANT
        $user = function_exists('user') ? user() : null;
        if ($user && $user->is_superadmin != 1 && !empty($user->id_sekolah)) {
            $data['id_sekolah'] = $user->id_sekolah;
        } elseif (inputPost('id_sekolah')) {
            $data['id_sekolah'] = inputPost('id_sekolah');
        }

        return $this->builder->insert($data);
    }

    public function editKelas($id)
    {
        $kelas = $this->getKelas($id);
        if (!empty($kelas)) {
            $data = $this->inputValues();
            
            if (inputPost('id_sekolah')) {
                $data['id_sekolah'] = inputPost('id_sekolah');
            }

            return $this->builder->where('id_kelas', $kelas->id_kelas)->update($data);
        }
        return false;
    }

    public function getDataKelas()
    {
        $this->builder->select('tb_kelas.*, tb_jurusan.jurusan, tb_guru.nama_guru as nama_wali_kelas, CONCAT(tb_kelas.tingkat, " ", tb_jurusan.jurusan, " ", tb_kelas.index_kelas) as kelas')
            ->join('tb_jurusan', 'tb_kelas.id_jurusan = tb_jurusan.id')
            ->join('tb_guru', 'tb_kelas.id_wali_kelas = tb_guru.id_guru', 'left');

        // <-- FILTER MULTI-TENANT
        $user = function_exists('user') ? user() : null;
        if ($user && $user->is_superadmin != 1 && !empty($user->id_sekolah)) {
            $this->builder->where('tb_kelas.id_sekolah', $user->id_sekolah);
        }

        return $this->builder->orderBy('tb_kelas.id_jurusan')
            ->orderBy('tb_kelas.tingkat')
            ->orderBy('tb_kelas.index_kelas')
            ->get()->getResult('array');
    }

    public function getKelas($id)
    {
        $this->builder->select('tb_kelas.*, tb_jurusan.jurusan, tb_guru.nama_guru as nama_wali_kelas, CONCAT(tb_kelas.tingkat, " ", tb_jurusan.jurusan, " ", tb_kelas.index_kelas) as kelas')
            ->join('tb_jurusan', 'tb_kelas.id_jurusan = tb_jurusan.id')
            ->join('tb_guru', 'tb_kelas.id_wali_kelas = tb_guru.id_guru', 'left')
            ->where('id_kelas', cleanNumber($id));

        // <-- FILTER MULTI-TENANT
        $user = function_exists('user') ? user() : null;
        if ($user && $user->is_superadmin != 1 && !empty($user->id_sekolah)) {
            $this->builder->where('tb_kelas.id_sekolah', $user->id_sekolah);
        }

        return $this->builder->get()->getRow();
    }

    public function getKelasByWali($id_guru)
    {
        $this->builder->select('tb_kelas.*, tb_jurusan.jurusan, tb_guru.nama_guru as nama_wali_kelas, CONCAT(tb_kelas.tingkat, " ", tb_jurusan.jurusan, " ", tb_kelas.index_kelas) as kelas')
            ->join('tb_jurusan', 'tb_kelas.id_jurusan = tb_jurusan.id')
            ->join('tb_guru', 'tb_kelas.id_wali_kelas = tb_guru.id_guru', 'left')
            ->where('id_wali_kelas', cleanNumber($id_guru));

        $user = function_exists('user') ? user() : null;
        if ($user && $user->is_superadmin != 1 && !empty($user->id_sekolah)) {
            $this->builder->where('tb_kelas.id_sekolah', $user->id_sekolah);
        }

        return $this->builder->get()->getRowArray();
    }

    public function getCategoryTree($categoryId, $categories)
    {
        $tree = array();
        $categoryId = cleanNumber($categoryId);
        if (!empty($categoryId)) {
            array_push($tree, $categoryId);
        }
        return $tree;
    }

    public function getKelasCountByJurusan($jurusanId)
    {
        // <-- FILTER MULTI-TENANT
        $user = function_exists('user') ? user() : null;
        if ($user && $user->is_superadmin != 1 && !empty($user->id_sekolah)) {
            $this->builder->where('tb_kelas.id_sekolah', $user->id_sekolah);
        }

        $tree = array();
        $jurusanId = cleanNumber($jurusanId);
        if (!empty($jurusanId)) {
            array_push($tree, $jurusanId);
        }

        $jurusanIds = $tree;
        if (countItems($jurusanIds) < 1) {
            return array();
        }

        return $this->builder->whereIn('tb_kelas.id_jurusan', $jurusanIds, false)->countAllResults();
    }

    public function deleteKelas($id)
    {
        $kelas = $this->getKelas($id);
        if (!empty($kelas)) {
            return $this->builder->where('id_kelas', $kelas->id_kelas)->delete();
        }
        return false;
    }

    public function getAllKelas()
    {
        $query = $this->select('tb_kelas.*, tb_jurusan.jurusan, CONCAT(tb_kelas.tingkat, " ", tb_jurusan.jurusan, " ", tb_kelas.index_kelas) as kelas')
            ->join('tb_jurusan', 'tb_kelas.id_jurusan = tb_jurusan.id', 'left');

        // <-- FILTER MULTI-TENANT
        $user = function_exists('user') ? user() : null;
        if ($user && $user->is_superadmin != 1 && !empty($user->id_sekolah)) {
            $query->where('tb_kelas.id_sekolah', $user->id_sekolah);
        }

        return $query->findAll();
    }

    public function getDistinctTingkat()
    {
        $this->builder->select('tingkat')->distinct()->orderBy('tingkat');
        
        $user = function_exists('user') ? user() : null;
        if ($user && $user->is_superadmin != 1 && !empty($user->id_sekolah)) {
            $this->builder->where('tb_kelas.id_sekolah', $user->id_sekolah);
        }

        return $this->builder->get()->getResultArray();
    }

    public function getDistinctIndexKelas()
    {
        $this->builder->select('index_kelas')->distinct()->orderBy('index_kelas');

        $user = function_exists('user') ? user() : null;
        if ($user && $user->is_superadmin != 1 && !empty($user->id_sekolah)) {
            $this->builder->where('tb_kelas.id_sekolah', $user->id_sekolah);
        }

        return $this->builder->get()->getResultArray();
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
                    if (isset($fields[0])) {
                        $fields[0] = preg_replace('/[\x00-\x1F\x80-\xFF]/', '', $fields[0]);
                    }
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
                    $tingkat = getCSVInputValue($item, 'tingkat');
                    $jurusanName = getCSVInputValue($item, 'jurusan');
                    $indexKelas = getCSVInputValue($item, 'index_kelas');

                    // Lookup id_jurusan
                    $jurusanModel = new JurusanModel();
                    
                    // <-- Filter Pencarian Jurusan berdasar sekolah
                    $user = function_exists('user') ? user() : null;
                    if ($user && $user->is_superadmin != 1 && !empty($user->id_sekolah)) {
                        $jurusanModel->where('id_sekolah', $user->id_sekolah);
                    }
                    $jurusan = $jurusanModel->where('jurusan', $jurusanName)->first();

                    if (!empty($jurusan)) {
                        $insertData = [
                            'tingkat' => $tingkat,
                            'id_jurusan' => $jurusan->id ?? $jurusan['id'],
                            'index_kelas' => $indexKelas,
                            'id_wali_kelas' => null, // Optional based on CSV
                        ];

                        // <-- OTOMATISASI MULTI-TENANT UNTUK KELAS
                        if ($user && $user->is_superadmin != 1 && !empty($user->id_sekolah)) {
                            $insertData['id_sekolah'] = $user->id_sekolah;
                        } else {
                            $idSekolahCSV = getCSVInputValue($item, 'id_sekolah', 'int');
                            $insertData['id_sekolah'] = !empty($idSekolahCSV) ? $idSekolahCSV : null;
                        }

                        $returnData = array_merge($insertData, ['jurusan' => $jurusanName]);

                        // Check for duplicate dengan id_sekolah
                        $this->builder->where('tingkat', $tingkat)
                            ->where('id_jurusan', $insertData['id_jurusan'])
                            ->where('index_kelas', $indexKelas);
                        if (isset($insertData['id_sekolah'])) {
                            $this->builder->where('id_sekolah', $insertData['id_sekolah']);
                        }
                        
                        $exists = $this->builder->countAllResults();

                        if ($exists > 0) {
                            return ['status' => 'duplicate', 'data' => $returnData];
                        }

                        $this->builder->insert($insertData);
                        return ['status' => 'success', 'data' => $returnData];
                    }
                }
                $i++;
            }
        }
    }
}