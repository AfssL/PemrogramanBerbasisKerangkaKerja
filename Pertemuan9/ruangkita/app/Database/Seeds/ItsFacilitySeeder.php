<?php
namespace App\Database\Seeds;
use CodeIgniter\Database\Seeder;
class ItsFacilitySeeder extends Seeder
{
    public function run() {
        $model=new \App\Models\SpaceModel();
        // add campus examples without overwriting existing records
        foreach ([
            ["Perpustakaan ITS", "Ruang Belajar", "Kampus ITS Sukolilo · Perpustakaan Pusat", 120, "Tersedia", "Pusat sumber informasi dan literatur akademik untuk menunjang pembelajaran dan penelitian sivitas akademika.", "Area baca; Koleksi pustaka; Area belajar", "https://www.its.ac.id/kehidupan-kampus/fasilitas/"],
            ["Smart Class TW1-506", "Ruang Kelas", "Tower 1 · Ruang TW1-506", 40, "Tersedia", "Ruang kelas pintar untuk kegiatan pembelajaran dan presentasi dengan dukungan teknologi interaktif.", "Proyektor interaktif; Area presentasi; Tempat duduk", "https://www.its.ac.id/pendidikan/fasilitas/ruang-kelas/"],
            ["Laboratorium Teknik Informatika", "Laboratorium", "Departemen Teknik Informatika", 32, "Tersedia", "Lingkungan praktikum dan penelitian untuk kegiatan akademik bidang komputasi.", "Area praktikum; Komputer; Ruang kerja", "https://www.its.ac.id/informatika/fasilitas/laboratorium/"],
            ["Graha Sepuluh Nopember", "Auditorium", "Kampus ITS Sukolilo · GSN", 500, "Tersedia", "Gedung pertemuan untuk berbagai kegiatan institusi, seminar dan acara berskala besar.", "Area pertemuan; Panggung; Tempat duduk", "https://www.its.ac.id/layanan/direktorat-kerjasama-dan-pengelolaan-usaha/"],
            ["Fasor ITS", "Olahraga", "Kampus ITS Sukolilo · Sarana Olahraga", 60, "Tersedia", "Sarana untuk mendukung kegiatan olahraga dan kebugaran di lingkungan kampus.", "Area olahraga; Area aktivitas fisik", "https://www.its.ac.id/statistika/fasilitas/fasilitas-umum/"],
            ["Masjid Manarul Ilmi", "Ibadah", "Kampus ITS Sukolilo · Manarul Ilmi", 300, "Tersedia", "Fasilitas ibadah dan kegiatan keagamaan di lingkungan kampus.", "Ruang ibadah; Area wudu", "https://www.its.ac.id/statistika/fasilitas/fasilitas-umum/"],
            ["Asrama Mahasiswa ITS", "Hunian", "Kawasan Asrama ITS Sukolilo", 80, "Tidak tersedia", "Fasilitas tempat tinggal mahasiswa yang berlokasi di area kampus ITS Sukolilo.", "Area hunian; Fasilitas bersama", "https://www.its.ac.id/dkpu/asrama-mahasiswa/"],
            ["Medical Center ITS", "Kesehatan", "Kampus ITS Sukolilo · Medical Center", 20, "Tersedia", "Unit layanan kesehatan yang melayani sivitas akademika dan masyarakat sekitar kampus.", "Area pelayanan; Ruang tunggu", "https://www.its.ac.id/layanan/direktorat-kerjasama-dan-pengelolaan-usaha/layanan-unit-usaha-mandiri/"],
            ["Student Advisory Center", "Layanan Mahasiswa", "Kampus ITS Sukolilo · SAC", 24, "Tersedia", "Fasilitas layanan dan pengembangan mahasiswa dalam lingkungan kampus.", "Area layanan; Area konsultasi", "https://www.its.ac.id/tkapal/fasilitas/fasilitas-umum/"],
            ["Student Center Prof Supeno", "Ruang Diskusi", "Departemen Teknik Informatika", 30, "Pemeliharaan", "Fasilitas kegiatan semi-outdoor bagi sivitas akademika, untuk berinteraksi dan berkegiatan bersama.", "Area kolaborasi; Area semi-outdoor", "https://www.its.ac.id/informatika/fasilitas/"],
            ["Smart Classroom Teknik Sipil", "Ruang Kelas", "Departemen Teknik Sipil", 35, "Tersedia", "Ruang pembelajaran yang dilengkapi sarana presentasi dan dukungan pembelajaran daring.", "Smart LCD proyektor; Media streamer; Audio", "https://www.its.ac.id/tsipil/fasilitas/"],
            ["Smart Classroom Teknik Geomatika", "Ruang Kelas", "Departemen Teknik Geomatika", 35, "Tersedia", "Ruang pembelajaran yang mendukung perkuliahan secara hybrid.", "Area pembelajaran; Perangkat hybrid", "https://www.its.ac.id/tgeomatika/fasilitas/"]
        ] as [$name,$category,$location,$capacity,$status,$description,$amenities,$source_url]) {
            if ($model->where('name',$name)->first()) continue;
            $hours='Konfirmasi kepada pengelola';
            $guidelines='Periksa jadwal dan izin penggunaan kepada pengelola. Jaga kebersihan dan patuhi ketentuan fasilitas.';
            $model->insert(compact('name','category','location','capacity','status','description','amenities','source_url','hours','guidelines'));
        }
    }
}
