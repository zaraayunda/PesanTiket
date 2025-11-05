<?php

namespace App\Controllers;

use App\Models\ModelTiket;
use App\Models\ModelJadwal;

class Laporan extends BaseController
{
    public function index()
    {
        
    }

    public function laporanpesanan()
    {
        $model = new ModelTiket();
        $data['data'] = $model->getlaporan1()->getResultArray();
        return view('laporan/laporanpesanan', $data);
    }
    public function cetaklappesanan()
    {
        $model = new ModelTiket();
        $tgla = $this->request->getPost('tanggalawal');
        $tglb = $this->request->getPost('tanggalakhir');

        // Pastikan format tanggal SQL (YYYY-MM-DD)
        $tgla = date('Y-m-d', strtotime($tgla));
        $tglb = date('Y-m-d', strtotime($tglb));

        $query = $model->getlaporanperperiode($tgla, $tglb)->getResultArray();
        $data = [
            'tgla' => $tgla,
            'tglb' => $tglb,
            'data' => $query
        ];

        echo view('laporan/laporanpesanan', $data);
    }
    public function laporanjadwal()
    {
        $model = new ModelJadwal();
        $data['data'] = $model->getlaporan1()->getResultArray();
        return view('laporan/laporanjadwal', $data);
    }
    public function cetaklapjadwal()
    {
        $model = new ModelJadwal();
        $tgla = $this->request->getPost('tanggalawal');
        $tglb = $this->request->getPost('tanggalakhir');

        // Pastikan format tanggal SQL (YYYY-MM-DD)
        $tgla = date('Y-m-d', strtotime($tgla));
        $tglb = date('Y-m-d', strtotime($tglb));

        $query = $model->getlaporanperperiode($tgla, $tglb)->getResultArray();
        $data = [
            'tgla' => $tgla,
            'tglb' => $tglb,
            'data' => $query
        ];

        echo view('laporan/laporanjadwal', $data);
    }

}
