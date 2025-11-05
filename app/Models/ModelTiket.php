<?php

namespace App\Models;

use CodeIgniter\Model;

class ModelTiket extends Model
{
    protected $table = 'tiket'; // Nama tabel
    protected $primaryKey = 'idtiket'; // Sesuaikan dengan primary key dari tabel Anda
    protected $allowedFields = ['idtiket','tanggaltiket', 'tiketidpengguna', 'tiketidjadwal', 'statustiket']; // Ganti dengan nama field yang diizinkan
    public function getTiket()
    {
        $builder = $this->db->table('tiket');
        $builder->select('tiket.*, pengguna.*, jadwal.*');
        $builder->join('pengguna', 'tiketidpengguna = idpengguna');
        $builder->join('jadwal', 'tiketidjadwal = idjadwal');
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

    public function updateTiket($data, $idtiket)
    {
        $query = $this->db->table('tiket')->update($data, array('idtiket' => $idtiket));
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

    public function getRiwayat($idpelanggan = null)
    {
        $builder = $this->db->table('tiket');
        $builder->select('tiket.*, pengguna.*, jadwal.*');
        $builder->join('pengguna', 'tiketidpengguna = idpengguna');
        $builder->join('jadwal', 'tiketidjadwal = idjadwal');

        if ($idpelanggan) {
            $builder->where('tiketidpengguna', $idpelanggan); // Menyaring pesanan berdasarkan ID pelanggan
        }

        return $builder->get();
    }

    public function getlaporan1()
    {
        // Use the builder to create a query with a join between kas_masuk and donatur
        $builder = $this->db->table('tiket');
        $builder->select('idtiket,tanggaltiket,username,nohp,tanggal,keberangkatan,tujuan,jamberangkat,hargatiket');
         $builder->join('pengguna', 'tiketidpengguna = idpengguna', 'left');
         $builder->join('jadwal', 'tiketidjadwal = idjadwal', 'left');
        return $builder->get();
    }

    public function getlaporanperperiode($tgla,$tglb)
    {
        // Use the builder to create a query with a join between kas_masuk and donatur
        $b = $this->db->query("
         SELECT idtiket,tanggaltiket,username,nohp,tanggal,keberangkatan,tujuan,jamberangkat,hargatiket FROM tiket
        JOIN pengguna ON tiketidpengguna = idpengguna
        JOIN jadwal ON tiketidjadwal = idjadwal
        where tanggaltiket between '$tgla' and '$tglb'
        ");
        return $b;
    }
}
