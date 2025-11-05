<?php

namespace App\Controllers;
use App\Models\ModelUser;

class User extends BaseController
{
    public function index()
    {
        $model = new ModelUser();
        $data['user'] = $model->getUser()->getResultArray();
        $data['newId'] = $model->generateId();
        echo view('user/v_user', $data);
    }

    public function save()
    {
        $model = new ModelUser();
        $data = array(
            'idpengguna' => $this->request->getPost('id'),
            'username' => $this->request->getPost('username'),
            'password' =>password_hash($this->request->getVar('password'),PASSWORD_DEFAULT),
            'email' => $this->request->getPost('email'),
            'nohp' => $this->request->getPost('nohp'),
            'level' => $this->request->getPost('level'),
            'status' => 'aktif',
        );

        if(!$this->validate([
            'id'=> [
                'rules'=>'required|is_unique[pengguna.idpengguna]',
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
        return redirect()->to('/user');
    }
    public function delete()
    {
        $model = new ModelUser();
        $id = $this->request->getPost('id');
        if ($id) {
            $model->deleteUser($id);
            return redirect()->to('/user/index');
        } else {
            session()->setFlashdata('error', 'ID user tidak ditemukan.');
            return redirect()->back();
        }
    }

    public function update()
    {
        $model = new ModelUser();
        $id = $this->request->getPost('id');
        $data = array(
            'username' => $this->request->getPost('username'),
            'password' =>password_hash($this->request->getVar('password'),PASSWORD_DEFAULT),
            'email' => $this->request->getPost('email'),
            'nohp' => $this->request->getPost('nohp'),
            'level' => $this->request->getPost('level'),
            'status' => $this->request->getPost('status'),
        );
        $model->updateuser($data, $id);
        return redirect()->to('/user/index');
    }
}
