<?php

namespace App\Controllers;

use App\Models\ModelJadwal;

class Home extends BaseController
{
    public function index(): string
    {
        return view('layout/home');
    }
    public function about(): string
    {
        return view('layout/about');
    }
    public function jurusan(): string
    {
        return view('layout/jurusan');
    }
    public function contact(): string
    {
        return view('layout/contact');
    }
    public function pelanggan(): string
    {
        $session = session();
        $level = $session->get('level');

        // Mengecek apakah pengguna sudah login dan levelnya 'pelanggan'
        if (!$session->get('masuk') || $level !== 'pelanggan') {
            session()->setFlashdata('error', 'Anda tidak memiliki akses ke halaman ini!');
            return redirect()->to('/Login/login');
        }

        // Inisialisasi model pengepul
        $jadwalModel = new ModelJadwal();

        // Ambil data pengepul dengan kuotakursi lebih dari 0
        $data['jadwal'] = $jadwalModel->where('kuotakursi >', 0)->findAll();

        // Ambil data pelanggan berdasarkan ID pengguna yang sedang login
        $data['idpengguna'] = $session->get('idpengguna');

        // Kirim data pengepul dan pelanggan ke view dalam folder layout
        return view('layout/pelanggan', $data);
    }
}
