<?php

namespace App\Commands;

use App\Models\UserModel;
use CodeIgniter\CLI\BaseCommand;
use CodeIgniter\CLI\CLI;

/** Buat admin baru atau reset password admin: php spark hangout:admin email@kamu.com "Nama" */
class HangoutAdmin extends BaseCommand
{
    protected $group       = 'HANGOUT';
    protected $name        = 'hangout:admin';
    protected $description = 'Buat akun admin, atau jadikan akun yang ada sebagai admin dan reset passwordnya.';
    protected $usage       = 'hangout:admin <email> [nama]';

    public function run(array $params)
    {
        $email = $params[0] ?? CLI::prompt('Email admin');
        $name  = $params[1] ?? 'Admin HANGOUT';

        if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
            CLI::error('Format email tidak valid.');

            return EXIT_ERROR;
        }

        $password = CLI::prompt('Password baru (minimal 8 karakter)');
        if (strlen($password) < 8) {
            CLI::error('Password terlalu pendek.');

            return EXIT_ERROR;
        }

        $users = new UserModel();
        $user  = $users->where('email', $email)->first();
        $data  = ['password' => password_hash($password, PASSWORD_DEFAULT), 'role' => 'admin'];

        $user ? $users->update($user['id'], $data) : $users->insert($data + ['name' => $name, 'email' => $email]);
        CLI::write("Admin siap: $email", 'green');

        return EXIT_SUCCESS;
    }
}
