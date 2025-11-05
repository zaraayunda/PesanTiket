<?php

namespace App\Controllers;
use App\Models\ModelJadwal;

class Jadwal extends BaseController
{
    public function index()
    {
        $model = new ModelJadwal();
        $data['jadwal'] = $model->getJadwal()->getResultArray();
        $data['newId'] = $model->generateId();
        echo view('jadwal/v_jadwal', $data);
    }

    public function save()
    {
        $model = new ModelJadwal();
        $data = array(
            'idjadwal' => $this->request->getPost('id'),
            'tanggal' => $this->request->getPost('tanggal'),
            'keberangkatan' => $this->request->getPost('keberangkatan'),
            'tujuan' => $this->request->getPost('tujuan'),
            'jamberangkat' => $this->request->getPost('jamberangkat'),
            'kuotakursi' => $this->request->getPost('kuotakursi'),
            'sisakursi' => $this->request->getPost('kuotakursi'),
            'hargatiket' => $this->request->getPost('hargatiket'),
            'statusjadwal' => 'tidak penuh',
        );

        if(!$this->validate([
            'id'=> [
                'rules'=>'required|is_unique[jadwal.idjadwal]',
                'errors'=> [
                    'required'=> '{field} Harus Diisi',
                    'id_unique'=> '{field} Sudah Ada '
                ]
            ]
        ])){
            session()->setFlashdata('error', $this->validator->listErrors());
            return redirect()->back()->withInput();
        }else{
            print_r($this->request->getVar());
        }
        $model->insertData($data);
        return redirect()->to('/jadwal');
    }
    public function delete()
    {
        $model = new ModelJadwal();
        $id = $this->request->getPost('id');
        if ($id) {
            $model->deleteJadwal($id);
            return redirect()->to('/jadwal/index');
        } else {
            session()->setFlashdata('error', 'ID Jadwal tidak ditemukan.');
            return redirect()->back();
        }
    }

    public function update()
    {
        $model = new ModelJadwal();
        $id = $this->request->getPost('id');
        $data = array(
            'tanggal' => $this->request->getPost('tanggal'),
            'keberangkatan' => $this->request->getPost('keberangkatan'),
            'tujuan' => $this->request->getPost('tujuan'),
            'jamberangkat' => $this->request->getPost('jamberangkat'),
            'kuotakursi' => $this->request->getPost('kuotakursi'),
            'hargatiket' => $this->request->getPost('hargatiket'),
            'statusjadwal' => $this->request->getPost('statusjadwal'),
        );
        $model->updateJadwal($data, $id);
        return redirect()->to('/jadwal/index');
    }

    public function datatgl()
{
    $model = new ModelJadwal();
    $tgl = $this->request->getPost('tanggal');

    // Pastikan format tanggal SQL (YYYY-MM-DD)
    $tgl = date('Y-m-d', strtotime($tgl));
    $newId = $model->generateId();

    // Ambil data laporan berdasarkan tanggal yang dipilih
    $query = $model->getData($tgl)->getResultArray();

    // Gabungkan data tanggal dan hasil query dalam satu array
    $data = [
        'tanggal' => $tgl,
        'newId' => $newId,
        'jadwal' => $query
    ];

    // Kirim data ke view
    echo view('jadwal/v_jadwal', $data);
}
}
