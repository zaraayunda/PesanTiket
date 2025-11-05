<?php

namespace App\Controllers;

use App\Models\ModelTiket;

class Tiket extends BaseController
{
    public function index()
    {
        $model = new ModelTiket();
        $data['tiket'] = $model->getTiket()->getResultArray();
        // $data['newId'] = $model->generateId();
        echo view('tiket/v_tiket', $data);
    }

    public function riwayatpesanan()
    { 
        $model = new ModelTiket();
        // Ambil ID pelanggan yang sedang login dari session
        $pelangganId = session()->get('idpengguna');
        if (!$pelangganId) {
            return redirect()->to('/login')->with('error', 'Harap login terlebih dahulu.');
        }

        // Ambil data pesanan berdasarkan ID pelanggan
        $data['tiket'] = $model->getRiwayat($pelangganId)->getResultArray(); // Mengambil pesanan dengan nama kategori sampah

        return view('tiket/v_riwayat', $data);
    }

    public function updateStatus()
    {
        $model = new ModelTiket();
        $id = $this->request->getPost('id');
        $status = $this->request->getPost('status');
        $data = [
            'statustiket' => $status,
        ];
        $model->updateTiket($data, $id);

        return redirect()->to('/tiket/index')->with('success', 'Status berhasil diperbarui');
    }

    public function save($prefix = 'T')
    {
        if ($this->request->isAJAX()) {
            try {
                $model = new ModelTiket(); // Ganti dengan model yang digunakan
                $data = $this->request->getJSON(true);

                // Buat ID Tiket dengan prefix
                $idTransaksi = strtoupper($prefix . bin2hex(random_bytes(5)));
                $tanggalHariIni = date('Y-m-d');

                $dataToInsert = [
                    'idtiket'        => $idTransaksi,
                    'tanggaltiket' => $tanggalHariIni,
                    'tiketidpengguna' => $data['idpengguna'],
                    'tiketidjadwal'   => $data['idjadwal'],
                    'statustiket'     => 'belum selesai',
                ];

                // Simpan data ke database
                $insertResult = $model->insert($dataToInsert);
                if ($insertResult !== false) { // Jika hasil insert bukan false, berarti data berhasil disimpan
                    return $this->response->setJSON([
                        'success' => true,
                        'message' => 'Tiket berhasil disimpan',
                        'idTiket' => $idTransaksi
                    ]);
                } else {
                    return $this->response->setJSON(['success' => false, 'message' => 'Gagal menyimpan data ke database']);
                }
            } catch (\Exception $e) {
                log_message('error', 'Error saat menyimpan tiket: ' . $e->getMessage());
                return $this->response->setJSON(['success' => false, 'message' => 'Terjadi kesalahan: ' . $e->getMessage()]);
            }
        }

        throw new \CodeIgniter\Exceptions\PageNotFoundException('Halaman tidak ditemukan');
    }
}
