<?php

namespace App\Filters;

use App\Models\UserModel;
use CodeIgniter\Filters\FilterInterface;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;

/** Hanya pengguna yang sudah login yang boleh lewat. */
class AuthFilter implements FilterInterface
{
    public function before(RequestInterface $request, $arguments = null)
    {
        $id   = session('user_id');
        $user = $id ? (new UserModel())->find($id) : null;

        if (! $user) {
            session()->remove(['user_id', 'name', 'role']);

            return redirect()->to('/login')->with('error', 'Silakan login dulu.');
        }

        // Selalu samakan dengan database, supaya perubahan role langsung berlaku.
        session()->set(['name' => $user['name'], 'role' => $user['role']]);
    }

    public function after(RequestInterface $request, ResponseInterface $response, $arguments = null)
    {
    }
}
