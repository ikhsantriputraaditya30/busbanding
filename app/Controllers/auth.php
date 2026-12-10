<?php

namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\Controller;

class Auth extends Controller
{
    // HALAMAN REGISTER
    public function register()
    {
        return view('auth/register');
    }

    // PROSES REGISTER
    public function processRegister()
    {
        $rules = [
            'name' => [
                'rules' => 'required|max_length[100]',
                'errors' => [
                    'required' => 'Nama wajib diisi.'
                ]
            ],
            'email' => [
                'rules' => 'required|valid_email|max_length[150]|is_unique[users.email]',
                'errors' => [
                    'required' => 'Email wajib diisi.',
                    'valid_email' => 'Format email tidak valid.',
                    'is_unique' => 'Email sudah terdaftar.'
                ]
            ],
            'phone' => [
                'rules' => 'permit_empty|max_length[20]'
            ],
            'password' => [
                'rules' => 'required|min_length[8]|matches[password_confirm]',
                'errors' => [
                    'required' => 'Password wajib diisi.',
                    'min_length' => 'Password minimal 8 karakter.',
                    'matches' => 'Konfirmasi password tidak cocok.'
                ]
            ],
            'password_confirm' => [
                'rules' => 'required',
                'errors' => [
                    'required' => 'Konfirmasi password wajib diisi.'
                ]
            ]
        ];

        if (!$this->validate($rules)) {
            return view('auth/register', [
                'validation' => $this->validator
            ]);
        }

        $userModel = new UserModel();

        $userModel->insert([
            'name' => trim($this->request->getPost('name')),
            'email' => strtolower(trim($this->request->getPost('email'))),
            'phone' => $this->request->getPost('phone') ?: null,
            'password' => password_hash(
                $this->request->getPost('password'),
                PASSWORD_DEFAULT
            ),
            'role' => 'user'
        ]);

        return redirect()->to(site_url('login'))
            ->with('success', 'Registrasi berhasil! Silakan login.');
    }

    // HALAMAN LOGIN
    public function login()
    {
        if (session()->get('logged_in')) {
            return redirect()->to(site_url('/'));
        }

        return view('auth/login');
    }

    // PROSES LOGIN
    public function processLogin()
    {
        $rules = [
            'email' => 'required|valid_email',
            'password' => 'required'
        ];

        if (!$this->validate($rules)) {
            return view('auth/login', [
                'validation' => $this->validator
            ]);
        }

        $email = strtolower(trim($this->request->getPost('email')));
        $password = $this->request->getPost('password');

        $userModel = new UserModel();

        $user = $userModel->where('email', $email)->first();

        if (!$user || !password_verify($password, $user['password'])) {
            return redirect()->back()
                ->withInput()
                ->with('error', 'Email atau password salah.');
        }

        // Membuat session login baru
        session()->regenerate(true);

        session()->set([
            'user_id' => $user['id'],
            'name' => $user['name'],
            'email' => $user['email'],
            'role' => $user['role'],
            'logged_in' => true
        ]);

        return redirect()->to(site_url('/'))
            ->with('success', 'Selamat datang di BandingBus!');
    }

    // LOGOUT
    public function logout()
    {
        session()->destroy();

        return redirect()->to(site_url('/'))
            ->with('success', 'Kamu berhasil logout.');
    }
}
