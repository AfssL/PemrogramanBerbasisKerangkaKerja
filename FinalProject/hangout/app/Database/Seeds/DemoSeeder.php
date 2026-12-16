<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class DemoSeeder extends Seeder
{
    public function run()
    {
        if ($this->db->table('users')->countAllResults() > 0) {
            echo "Data sudah ada, seeder dilewati.\n";

            return;
        }

        $now   = date('Y-m-d H:i:s');
        $stamp = ['created_at' => $now, 'updated_at' => $now];

        $users = [
            ['Admin HANGOUT', 'admin@hangout.test', 'admin123', 'admin'],
            ['Budi Santoso', 'budi@hangout.test', 'user1234', 'user'],
            ['Sari Lestari', 'sari@hangout.test', 'user1234', 'user'],
            ['Rizky Pratama', 'rizky@hangout.test', 'user1234', 'user'],
        ];
        foreach ($users as [$name, $email, $password, $role]) {
            $this->db->table('users')->insert([
                'name' => $name, 'email' => $email, 'role' => $role,
                'password' => password_hash($password, PASSWORD_DEFAULT),
            ] + $stamp);
        }

        foreach (['Workshop', 'Gathering', 'Kompetisi', 'Seminar'] as $name) {
            $this->db->table('categories')->insert(['name' => $name] + $stamp);
        }

        $communities = [
            ['Ngoding Bareng', 'Komunitas belajar pemrograman untuk mahasiswa.'],
            ['Lensa Kampus', 'Komunitas fotografi dan videografi.'],
            ['Gamers Kampus', 'Tempat kumpul dan turnamen game.'],
        ];
        foreach ($communities as [$name, $description]) {
            $this->db->table('communities')->insert(compact('name', 'description') + $stamp);
        }

        // [komunitas, kategori, judul, deskripsi, lokasi, selisih hari, jam, kuota]
        $events = [
            [1, 1, 'Workshop CodeIgniter 4', 'Belajar MVC dan CRUD dari nol.', 'Lab Komputer 2', 5, '09:00', 30],
            [2, 2, 'Hunting Foto Sore', 'Jalan santai sambil memotret.', 'Taman Kota', 9, '15:30', 20],
            [3, 3, 'Turnamen Mobile Game', 'Turnamen antar jurusan.', 'Aula Gedung C', 14, '10:00', 40],
            [1, 4, 'Seminar Karier IT', 'Obrolan karier bersama alumni.', 'Ruang Seminar', -7, '13:00', 100],
        ];
        foreach ($events as [$community, $category, $title, $description, $location, $days, $hour, $quota]) {
            $this->db->table('events')->insert([
                'community_id' => $community, 'category_id' => $category,
                'title' => $title, 'description' => $description, 'location' => $location,
                'event_date' => date('Y-m-d', strtotime("$days days")) . " $hour:00",
                'quota' => $quota,
            ] + $stamp);
        }

        foreach ([[1, 2, 'terdaftar'], [1, 3, 'terdaftar'], [2, 4, 'terdaftar'], [4, 2, 'hadir'], [4, 3, 'hadir'], [4, 4, 'absen']] as [$event, $user, $attendance]) {
            $this->db->table('registrations')->insert(['event_id' => $event, 'user_id' => $user, 'attendance' => $attendance]);
        }
    }
}
