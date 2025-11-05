<?php

namespace App\Controllers;
use App\Models\ModelKendaraan;

class Kendaraan extends BaseController
{
    public function index()
    {
        $model = new ModelKendaraan();
        $data['kendaraan'] = $model->getKendaraan()->getResultArray();
        $data['newId'] = $model->generateId();
        echo view('kendaraan/v_kendaraan', $data);
    }

    public function save()
    {
        $model = new ModelKendaraan();
        $data = array(
            'idkendaraan' => $this->request->getPost('id'),
            'namakendaraan' => $this->request->getPost('namakendaraan'),
            'platkendaraan' => $this->request->getPost('platkendaraan'),
            'kapasitas' => $this->request->getPost('kapasitas'),
        );

        if(!$this->validate([
            'id'=> [
                'rules'=>'required|is_unique[kendaraan.idkendaraan]',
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
        return redirect()->to('/kendaraan');
    }
    public function delete()
    {
        $model = new ModelKendaraan();
        $id = $this->request->getPost('id');
        if ($id) {
            $model->deleteKendaraan($id);
            return redirect()->to('/kendaraan/index');
        } else {
            session()->setFlashdata('error', 'ID user tidak ditemukan.');
            return redirect()->back();
        }
    }

    public function update()
    {
        $model = new ModelKendaraan();
        $id = $this->request->getPost('id');
        $data = array(
            'namakendaraan' => $this->request->getPost('namakendaraan'),
            'platkendaraan' => $this->request->getPost('platkendaraan'),
            'kapasitas' => $this->request->getPost('kapasitas'),
        );
        $model->updateKendaraan($data, $id);
        return redirect()->to('/kendaraan/index');
    }
}
