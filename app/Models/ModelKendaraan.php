<?php

namespace App\Models;

use CodeIgniter\Model;

class ModelKendaraan extends Model
{
    // protected $table = 'tabeluser'; // Nama tabel
    // protected $primaryKey = 'iduser'; // Sesuaikan dengan primary key dari tabel Anda
    // protected $allowedFields = ['iduser', 'namauser', 'email', 'password', 'level']; // Ganti dengan nama field yang diizinkan
    public function getKendaraan()
    {
        $builder = $this->db->table('kendaraan');
        return $builder->get();
    }
    public function insertData($data)
    {
        $this->db->table('kendaraan')->insert($data);
    }
    public function deleteKendaraan($id)
    {
        $query = $this->db->table('kendaraan')->delete(array('idkendaraan' => $id));
        return $query;
    }

    public function updateKendaraan($data, $id)
    {
        $query = $this->db->table('kendaraan')->update($data, array('idkendaraan' => $id));
        return $query;
    }

    public function generateId()
    {
        $query = $this->db->query("SELECT MAX(SUBSTRING(idkendaraan, 4, 4)) AS nourut FROM kendaraan");
        $row = $query->getRowArray();
        $nourut = (int) $row['nourut'] + 1;
        $newId = 'KDR' . str_pad($nourut, 4, '0', STR_PAD_LEFT);
        return $newId;
    }
}
