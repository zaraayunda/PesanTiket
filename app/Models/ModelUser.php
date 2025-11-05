<?php

namespace App\Models;

use CodeIgniter\Model;

class ModelUser extends Model
{
    // protected $table = 'tabeluser'; // Nama tabel
    // protected $primaryKey = 'iduser'; // Sesuaikan dengan primary key dari tabel Anda
    // protected $allowedFields = ['iduser', 'namauser', 'email', 'password', 'level']; // Ganti dengan nama field yang diizinkan
    public function getUser()
    {
        $builder = $this->db->table('pengguna');
        return $builder->get();
    }
    public function insertData($data)
    {
        $this->db->table('pengguna')->insert($data);
    }
    public function deleteUser($id)
    {
        $query = $this->db->table('pengguna')->delete(array('idpengguna' => $id));
        return $query;
    }

    public function updateuser($data, $id)
    {
        $query = $this->db->table('pengguna')->update($data, array('idpengguna' => $id));
        return $query;
    }

    public function ceklogin($username)
    {
        return $this->db->table('pengguna')->where(array('username' => $username))->get()->getRowArray();
    }

    public function generateId()
    {
        $query = $this->db->query("SELECT MAX(SUBSTRING(idpengguna, 4, 4)) AS nourut FROM pengguna");
        $row = $query->getRowArray();
        $nourut = (int) $row['nourut'] + 1;
        $newId = 'USR' . str_pad($nourut, 4, '0', STR_PAD_LEFT);
        return $newId;
    }
    public function cekuser($username)
    {
        $query = $this->db->table('pengguna')->where('username', $username)->get();
        return $query->getRowArray(); // Mengembalikan array jika data ditemukan, null jika tidak ada.
    }
}
