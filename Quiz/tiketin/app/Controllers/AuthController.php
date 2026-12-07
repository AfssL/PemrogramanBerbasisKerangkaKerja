<?php

namespace App\Controllers;

use App\Models\UserModel;
use App\Models\RoleModel;
use App\Models\ActivityLogModel;

class AuthController extends BaseController
{
    public function login()
    {
        return view('auth/login', ['title' => 'Masuk Akun – TIKETIN']);
    }

    public function register()
    {
        $roleModel = new RoleModel();
        return view('auth/register', [
            'title' => 'Daftar Akun Baru – TIKETIN',
            'roles' => $roleModel->findAll(),
        ]);
    }

    public function processLogin()
    {
        $userModel = new UserModel();
        $logModel  = new ActivityLogModel();

        $email    = strtolower(trim((string) $this->request->getPost('email')));
        $password = (string) $this->request->getPost('password');

        $user = $userModel->getUserWithRoleByEmail($email);
        if (! $user || ! password_verify($password, $user['password'])) {
            return redirect()->back()->withInput()->with('error', 'Email atau kata sandi tidak sesuai.');
        }

        if ($user['status'] !== 'Active') {
            return redirect()->back()->with('error', 'Akun Anda sedang dinonaktifkan oleh Super Admin.');
        }

        session()->set([
            'isLoggedIn' => true,
            'user_id'    => $user['id'],
            'name'       => $user['name'],
            'email'      => $user['email'],
            'role_id'    => $user['role_id'],
            'role_name'  => $user['role_name'],
        ]);

        $logModel->record($user['id'], 'LOGIN', "Login berhasil sebagai {$user['role_name']}", $this->request->getIPAddress());

        return match ($user['role_name']) {
            'admin'     => redirect()->to('/admin/dashboard')->with('success', "Selamat datang, {$user['name']}!"),
            'organizer' => redirect()->to('/organizer/dashboard')->with('success', "Selamat datang, {$user['name']}!"),
            'officer'   => redirect()->to('/officer/checkin')->with('success', "Selamat datang, {$user['name']}!"),
            default     => redirect()->to('/')->with('success', "Selamat datang kembali, {$user['name']}!"),
        };
    }

    public function processRegister()
    {
        $rules = [
            'role_name' => 'required|in_list[customer,organizer,officer,admin]',
            'name'      => 'required|min_length[3]|max_length[100]',
            'email'     => 'required|valid_email|is_unique[users.email]',
            'phone'     => 'required|min_length[8]|max_length[20]',
            'password'  => 'required|min_length[6]',
        ];

        if (! $this->validate($rules)) {
            return redirect()->back()->withInput()->with('errors', $this->validator->getErrors());
        }

        $roleModel = new RoleModel();
        $userModel = new UserModel();
        $logModel  = new ActivityLogModel();

        $roleName = (string) $this->request->getPost('role_name');
        $role     = $roleModel->where('role_name', $roleName)->first();

        $userId = $userModel->insert([
            'role_id'  => $role['id'] ?? 4,
            'name'     => trim((string) $this->request->getPost('name')),
            'email'    => strtolower(trim((string) $this->request->getPost('email'))),
            'phone'    => trim((string) $this->request->getPost('phone')),
            'password' => password_hash((string) $this->request->getPost('password'), PASSWORD_BCRYPT),
            'status'   => 'Active',
        ]);

        session()->set([
            'isLoggedIn' => true,
            'user_id'    => $userId,
            'name'       => $this->request->getPost('name'),
            'email'      => $this->request->getPost('email'),
            'role_id'    => $role['id'] ?? 4,
            'role_name'  => $roleName,
        ]);

        $logModel->record($userId, 'REGISTER', "Registrasi akun baru sebagai {$roleName}", $this->request->getIPAddress());

        return redirect()->to('/')->with('success', 'Registrasi berhasil! Akun Anda telah aktif.');
    }

    public function logout()
    {
        $userId = session()->get('user_id');
        if ($userId) {
            (new ActivityLogModel())->record($userId, 'LOGOUT', 'Pengguna keluar dari sistem.', $this->request->getIPAddress());
        }
        session()->destroy();
        return redirect()->to('/login')->with('info', 'Anda telah keluar dari sesi.');
    }

    public function profile()
    {
        $user = (new UserModel())->find(session()->get('user_id'));
        return view('auth/profile', ['title' => 'Profil Saya – TIKETIN', 'user' => $user]);
    }

    public function updateProfile()
    {
        $userModel = new UserModel();
        $userId    = session()->get('user_id');

        $data = [
            'name'  => trim((string) $this->request->getPost('name')),
            'phone' => trim((string) $this->request->getPost('phone')),
        ];

        $newPassword = (string) $this->request->getPost('password');
        if ($newPassword !== '') {
            $data['password'] = password_hash($newPassword, PASSWORD_BCRYPT);
        }

        $userModel->update($userId, $data);
        session()->set('name', $data['name']);

        return redirect()->back()->with('success', 'Profil berhasil diperbarui.');
    }

    public function manageUsers()
    {
        $users = (new UserModel())->getAllUsersWithRoles();
        return view('admin/users', ['title' => 'Kelola Pengguna – TIKETIN', 'users' => $users]);
    }

    public function toggleUserStatus(int $id)
    {
        $userModel = new UserModel();
        $target    = $userModel->find($id);
        if ($target && $target['id'] !== session()->get('user_id')) {
            $newStatus = $target['status'] === 'Active' ? 'Inactive' : 'Active';
            $userModel->update($id, ['status' => $newStatus]);
            (new ActivityLogModel())->record(session()->get('user_id'), 'TOGGLE_USER', "Status {$target['email']} -> {$newStatus}", $this->request->getIPAddress());
        }
        return redirect()->back()->with('success', 'Status akun pengguna berhasil diperbarui.');
    }
}
