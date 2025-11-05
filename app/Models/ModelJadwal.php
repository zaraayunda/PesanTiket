<?php

namespace App\Models;

use CodeIgniter\Model;

class ModelJadwal extends Model
{
    protected $table = 'jadwal'; // Nama tabel
    protected $primaryKey = 'idjadwal'; // Sesuaikan dengan primary key dari tabel Anda
    protected $allowedFields = ['idjadwal', 'tanggal', 'keberangkatan', 'tujuan', 'jamberangkat', 'kuotakursi', 'hargatiket', 'statustiket']; // Ganti dengan nama field yang diizinkan
    public function getJadwal()
    {
        $builder = $this->db->table('jadwal');
        return $builder->get();
    }
    public function insertData($data)
    {
        $this->db->table('jadwal')->insert($data);
    }
    public function deleteJadwal($id)
    {
        $query = $this->db->table('jadwal')->delete(array('idjadwal' => $id));
        return $query;
    }

    public function updateJadwal($data, $id)
    {
        $query = $this->db->table('jadwal')->update($data, array('idjadwal' => $id));
        return $query;
    }

    public function generateId()
    {
        $query = $this->db->query("SELECT MAX(SUBSTRING(idjadwal, 4, 4)) AS nourut FROM jadwal");
        $row = $query->getRowArray();
        $nourut = (int) $row['nourut'] + 1;
        $newId = 'JD' . str_pad($nourut, 4, '0', STR_PAD_LEFT);
        return $newId;
    }

    public function getData($tgl)
    {
        // Use the builder to create a query with a join between kas_masuk and donatur
        $b = $this->db->query(" SELECT * from jadwal where tanggal = '$tgl'");
        return $b;
    }


    public function getlaporan1()
    {
        // Use the builder to create a query with a join between kas_masuk and donatur
        $b = $this->db->query("
         SELECT * from jadwal
        ");
        return $b;
    }

    public function getlaporanperperiode($tgla,$tglb)
    {
        // Use the builder to create a query with a join between kas_masuk and donatur
        $b = $this->db->query("
         SELECT * from jadwal
        where tanggal between '$tgla' and '$tglb'
        ");
        return $b;
    }
}
