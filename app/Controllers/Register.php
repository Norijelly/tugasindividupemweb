<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use App\Models\UserModel;

class Register extends BaseController
{
    public function index()
    {
        if (session()->get('isLoggedIn')) {
            return redirect()->to('/dashboard');
        }

        echo view('layout/v_head');
        echo view('admin/v_register');
        echo view('layout/v_footer');
    }

    public function store()
    {
        $validation = \Config\Services::validation();

        $validation->setRules([
            'username' => 'required|min_length[3]',
            'email' => 'required|valid_email',
            'password' => 'required|min_length[6]',
            'confirm_password' => 'required|matches[password]'
        ]);

        if (!$validation->withRequest($this->request)->run()) {
            return redirect()->back()->withInput()->with('errors', $validation->getErrors());
        }

        $username = $this->request->getPost('username');
        $email    = $this->request->getPost('email');
        $password = $this->request->getPost('password');

        $userModel = new UserModel();

        // Cek username sudah ada atau belum
        if ($userModel->where('username', $username)->first()) {
            return redirect()->back()->withInput()->with('error', 'Username already exists');
        }

        // Cek email sudah ada atau belum
        if ($userModel->where('email', $email)->first()) {
            return redirect()->back()->withInput()->with('error', 'Email already exists');
        }

        // Hash password
        $hashedPassword = password_hash($password, PASSWORD_DEFAULT);

        // Data yang diinsert sesuai tabel
        $data = [
            'username' => $username,
            'email'    => $email,
            'password' => $hashedPassword,
        ];

        if ($userModel->insert($data)) {
            session()->setFlashdata('success', 'Registration successful! Please login.');
            return redirect()->to('/login');
        } else {
            return redirect()->back()->withInput()->with('error', 'Registration failed');
        }
    }
}
