<?php
namespace App\Database\Seeds;
use CodeIgniter\Database\Seeder;
class DatabaseSeeder extends Seeder
{
    public function run() {
        $users = new \App\Models\UserModel();
        foreach ([['Administrator','admin@ruangkita.test','admin'],['Petugas Kampus','staff@ruangkita.test','staff']] as [$name,$email,$role]) {
            if (!$users->where('email',$email)->first()) $users->insert(['name'=>$name,'email'=>$email,'role'=>$role,'password'=>password_hash('RuangKita123!',PASSWORD_DEFAULT)]);
        }
        $spaces = new \App\Models\SpaceModel();
        foreach ([
            ['Studio Kolaborasi','Ruang Diskusi','Gedung A · Lantai 2',12,'Tersedia','Ruang kerja kelompok dengan papan tulis, layar presentasi dan meja modular.'],
            ['Lab Komputasi Aurora','Laboratorium','Gedung B · Lantai 3',36,'Tersedia','Laboratorium komputer untuk praktikum, pemrograman dan riset mahasiswa.'],
            ['Auditorium Nusa','Auditorium','Gedung C · Lantai 1',150,'Tersedia','Ruang seminar dengan panggung, proyektor dan sistem audio.'],
            ['Sudut Baca Senja','Ruang Belajar','Perpustakaan · Lantai 2',24,'Tersedia','Area belajar tenang dengan pencahayaan alami dan stopkontak.'],
            ['Ruang Diskusi Arunika','Ruang Diskusi','Gedung A · Lantai 1',8,'Pemeliharaan','Ruang diskusi kecil sedang menjalani pengecekan fasilitas.'],
            ['Lab Multimedia','Laboratorium','Gedung B · Lantai 2',28,'Tidak tersedia','Fasilitas produksi konten dan editing multimedia.'],
        ] as [$name,$category,$location,$capacity,$status,$description]) {
            if (!$spaces->where('name',$name)->first()) $spaces->insert(compact('name','category','location','capacity','status','description'));
        }
    }
}
