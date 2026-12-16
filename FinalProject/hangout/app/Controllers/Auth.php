<?php

namespace App\Controllers;

use App\Models\UserModel;

class Auth extends BaseController
{
    public function login()
    {
        if (session('user_id')) {
            return redirect()->to('/dashboard');
        }
        if ($event = (int) $this->request->getGet('event')) {
            session()->setTempdata('intended_event', $event, 600);
        }

        return view('auth/login');
    }

    public function attempt()
    {
        // Batasi 10 percobaan per menit per alamat IP.
        if (! service('throttler')->check('login-' . md5($this->request->getIPAddress()), 10, MINUTE)) {
            return redirect()->back()->with('error', 'Terlalu banyak percobaan. Coba lagi sebentar.');
        }

        $user = (new UserModel())->where('email', (string) $this->request->getPost('email'))->first();

        if (! $user || ! password_verify((string) $this->request->getPost('password'), $user['password'])) {
            return redirect()->back()->withInput()->with('error', 'Email atau password salah.');
        }

        session()->regenerate(true);
        session()->set(['user_id' => $user['id'], 'name' => $user['name'], 'role' => $user['role']]);

        $event  = (int) session()->getTempdata('intended_event');
        $target = $event && $user['role'] === 'user' ? "/events/$event" : '/dashboard';
        session()->removeTempdata('intended_event');

        return redirect()->to($target)->with('success', 'Halo, ' . $user['name'] . '!');
    }

    public function register()
    {
        return view('auth/register');
    }

    public function store()
    {
        $rules = [
            'name'             => ['label' => 'Nama', 'rules' => 'required|min_length[3]|max_length[100]'],
            'email'            => ['label' => 'Email', 'rules' => 'required|valid_email|max_length[150]|is_unique[users.email]'],
            'password'         => ['label' => 'Password', 'rules' => 'required|min_length[8]|max_length[72]'],
            'password_confirm' => ['label' => 'Konfirmasi password', 'rules' => 'required|matches[password]'],
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = $this->validator->getValidated();

        (new UserModel())->insert([
            'name'     => $data['name'],
            'email'    => $data['email'],
            'password' => password_hash($data['password'], PASSWORD_DEFAULT),
            'role'     => 'user', // pendaftar baru tidak pernah jadi admin
        ]);

        return redirect()->to('/login')->with('success', 'Akun berhasil dibuat. Silakan login.');
    }

    public function logout()
    {
        session()->destroy();

        return redirect()->to('/login');
    }
}
