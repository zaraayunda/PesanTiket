<?php

namespace App\Controllers;

use App\Models\ModelUser;

class Login extends BaseController
{
    public function login(): string
    {
        return view('masuk/v_login');
    }
    public function registrasi()
    {
        $model = new ModelUser();
        $data['newId'] = $model->generateId();
        echo view('masuk/v_registrasi', $data);
    }

    public function save()
    {
        $model = new ModelUser();
        $username = $this->request->getPost('username');

        $data = [
            'idpengguna' => $this->request->getPost('idpengguna'),
            'username' => $username,
            'email' => $this->request->getPost('email'),
            'password' => password_hash($this->request->getPost('password'), PASSWORD_DEFAULT),
            'nohp' => $this->request->getPost('nohp'),
            'level' => 'pelanggan',
            'status' => 'aktif',
        ];

        try {
            // Validasi username
            $cek = $model->cekuser($username);
            if ($cek) {
                session()->setFlashdata('error', 'Username sudah ada.');
                return redirect()->back()->withInput(); // Mengembalikan ke halaman sebelumnya dengan input.
            }

            $model->insertData($data); // Menyimpan data baru
            session()->setFlashdata('success', 'Data berhasil disimpan.');
        } catch (\Exception $e) {
            session()->setFlashdata('error', 'Gagal menyimpan data: ' . $e->getMessage());
        }

        return redirect()->to('/login/login');
    }


    public function ceklogin()
    {
        $session = session();
        $model = new ModelUser();
        $username = $this->request->getPost('username');
        $password = $this->request->getPost('password');

        // Mendapatkan data user untuk level selain admin
        $cek = $model->ceklogin($username);

        if ($cek) {
            // Memeriksa apakah level user adalah 'admin'
            if ($cek['level'] === 'admin') {
                if ($cek['status'] === 'aktif') {
                    $pass = $cek['password'];
                    $verify_pass = password_verify($password, $pass);

                    if ($verify_pass) {
                        session()->set('idpengguna', $cek['idpengguna']);
                        session()->set('username', $cek['username']);
                        session()->set('masuk', TRUE);
                        session()->set('level', $cek['level']);
                        return redirect()->to('/main');
                    } else {
                        $session->setFlashdata('msg', 'Password Salah');
                        return redirect()->to('/Login/login');
                    }
                } else {
                    $session->setFlashdata('msg', 'Akun terblokir');
                    return redirect()->to('/Login/login');
                }
            }
            // Memeriksa level user selain 'admin' (seperti pelanggan)
            else {
                if ($cek['status'] === 'aktif') {
                    $pass = $cek['password'];
                    $verify_pass = password_verify($password, $pass);

                    if ($verify_pass) {
                        // Menyiapkan data untuk pelanggan
                        // $data['data'] = $model->getUser()->getResultArray();
                        session()->set('idpengguna', $cek['idpengguna']);
                        session()->set('username', $cek['username']);
                        session()->set('masuk', TRUE);
                        session()->set('level', $cek['level']);
                        return redirect()->to('/home/pelanggan');
                    } else {
                        $session->setFlashdata('msg', 'Password Salah');
                        return redirect()->to('/Login/login');
                    }
                } else {
                    $session->setFlashdata('msg', 'Akun terblokir');
                    return redirect()->to('/Login/login');
                }
            }
        } else {
            $session->setFlashdata('msg', 'Username tidak ditemukan');
            return redirect()->to('/Login/login');
        }
    }

    public function logout()
    {
        $session = session();
        $session->destroy();
        return redirect()->to('/home');
    }

    public function cekuserAjax()
    {
        $model = new ModelUser();
        $username = $this->request->getPost('username');
        $isExist = $this->$model->cekuser($username);
        return json_encode([
            'exists' => $isExist,
            'message' => $isExist ? 'Username sudah digunakan.' : 'Username tersedia.',
        ]);
    }
}
