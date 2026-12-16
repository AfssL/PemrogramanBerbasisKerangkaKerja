<?php

namespace App\Controllers;

use App\Models\UserModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Users extends BaseController
{
    public function index()
    {
        $q     = trim((string) $this->request->getGet('q'));
        $model = (new UserModel())
            ->select('users.id, users.name, users.email, users.role')
            ->select('(SELECT COUNT(*) FROM registrations r WHERE r.user_id = users.id) AS registrations', false);

        if ($q !== '') {
            $model->groupStart()->like('name', $q)->orLike('email', $q)->groupEnd();
        }

        return view('users/index', [
            'users' => $model->orderBy('name')->paginate(15),
            'pager' => $model->pager,
            'q'     => $q,
        ]);
    }

    public function role(int $id)
    {
        $role = $this->request->getPost('role');
        if ($error = $this->guard($id)) {
            return redirect()->to('/users')->with('error', $error);
        }
        if (! in_array($role, ['admin', 'user'], true)) {
            return redirect()->to('/users')->with('error', 'Role tidak valid.');
        }
        (new UserModel())->update($id, ['role' => $role]);

        return redirect()->to('/users')->with('success', 'Role diperbarui.');
    }

    public function delete(int $id)
    {
        if ($error = $this->guard($id)) {
            return redirect()->to('/users')->with('error', $error);
        }
        (new UserModel())->delete($id);

        return redirect()->to('/users')->with('success', 'Pengguna dihapus.');
    }

    /** Admin tidak boleh mengubah akunnya sendiri, supaya selalu tersisa satu admin. */
    private function guard(int $id): ?string
    {
        if (! (new UserModel())->find($id)) {
            throw PageNotFoundException::forPageNotFound();
        }

        return $id === (int) session('user_id') ? 'Akunmu sendiri tidak bisa diubah atau dihapus.' : null;
    }
}
