<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // Seed Roles
        $this->db->table('roles')->insertBatch([
            ['id' => 1, 'role_name' => 'admin', 'description' => 'Super Admin'],
            ['id' => 2, 'role_name' => 'organizer', 'description' => 'Event Organizer'],
            ['id' => 3, 'role_name' => 'officer', 'description' => 'Ticket Officer'],
            ['id' => 4, 'role_name' => 'customer', 'description' => 'Customer'],
        ]);

        // Seed Users (Password: password123)
        $hash = password_hash('password123', PASSWORD_BCRYPT);
        $this->db->table('users')->insertBatch([
            ['id' => 1, 'role_id' => 1, 'name' => 'Administrator Utama', 'email' => 'admin@tiketin.id', 'password' => $hash, 'phone' => '0812-0000-1111', 'status' => 'Active', 'created_at' => date('Y-m-d H:i:s')],
            ['id' => 2, 'role_id' => 2, 'name' => 'JatimLive Organizer', 'email' => 'organizer@tiketin.id', 'password' => $hash, 'phone' => '0811-2233-4455', 'status' => 'Active', 'created_at' => date('Y-m-d H:i:s')],
            ['id' => 3, 'role_id' => 3, 'name' => 'Raka Pratama (Petugas Gate)', 'email' => 'officer@tiketin.id', 'password' => $hash, 'phone' => '0856-7788-9900', 'status' => 'Active', 'created_at' => date('Y-m-d H:i:s')],
            ['id' => 4, 'role_id' => 4, 'name' => 'Budi Santoso', 'email' => 'budi@email.com', 'password' => $hash, 'phone' => '0812-3456-7890', 'status' => 'Active', 'created_at' => date('Y-m-d H:i:s')],
        ]);

        // Seed Event Categories
        $this->db->table('event_categories')->insertBatch([
            ['id' => 1, 'category_name' => 'Musik & Konser', 'description' => 'Konser musik dan pertunjukan'],
            ['id' => 2, 'category_name' => 'Seminar & Workshop', 'description' => 'Konferensi dan pelatihan'],
            ['id' => 3, 'category_name' => 'Festival', 'description' => 'Festival kuliner dan budaya'],
            ['id' => 4, 'category_name' => 'Olahraga', 'description' => 'Turnamen dan pertandingan olahraga'],
        ]);

        // Seed Events
        $this->db->table('events')->insertBatch([
            [
                'id'           => 1,
                'organizer_id' => 2,
                'category_id'  => 1,
                'event_name'   => 'Music Fest 2026',
                'slug'         => 'music-fest-2026',
                'description'  => 'Festival musik tahunan terbesar di Jawa Timur dengan tata panggung spektakuler.',
                'event_date'   => '2026-04-12',
                'start_time'   => '15:00:00',
                'end_time'     => '23:00:00',
                'venue'        => 'JIEC, Surabaya',
                'address'      => 'Jl. Ahmad Yani No. 88, Surabaya',
                'status'       => 'Published',
                'created_at'   => date('Y-m-d H:i:s'),
            ],
            [
                'id'           => 2,
                'organizer_id' => 2,
                'category_id'  => 2,
                'event_name'   => 'Tech Conference 2026',
                'slug'         => 'tech-conference-2026',
                'description'  => 'Konferensi teknologi dan pengembangan perangkat lunak modern bersama praktisi industri.',
                'event_date'   => '2026-04-21',
                'start_time'   => '08:30:00',
                'end_time'     => '16:30:00',
                'venue'        => 'ITS Convention Hall',
                'address'      => 'Kampus ITS Sukolilo, Surabaya',
                'status'       => 'Published',
                'created_at'   => date('Y-m-d H:i:s'),
            ],
        ]);

        // Seed Ticket Categories
        $this->db->table('ticket_categories')->insertBatch([
            ['event_id' => 1, 'ticket_name' => 'Regular', 'price' => 150000, 'quota' => 300, 'reserved_qty' => 0, 'sold_qty' => 215, 'max_per_order' => 4, 'status' => 'Active'],
            ['event_id' => 1, 'ticket_name' => 'VIP Front Stage', 'price' => 250000, 'quota' => 80, 'reserved_qty' => 0, 'sold_qty' => 62, 'max_per_order' => 4, 'status' => 'Active'],
            ['event_id' => 2, 'ticket_name' => 'Mahasiswa / Pelajar', 'price' => 75000, 'quota' => 150, 'reserved_qty' => 0, 'sold_qty' => 98, 'max_per_order' => 2, 'status' => 'Active'],
            ['event_id' => 2, 'ticket_name' => 'General Pass', 'price' => 150000, 'quota' => 200, 'reserved_qty' => 0, 'sold_qty' => 112, 'max_per_order' => 5, 'status' => 'Active'],
        ]);
    }
}
