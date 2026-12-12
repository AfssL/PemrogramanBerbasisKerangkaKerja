<?php
namespace App\Database\Seeds;
use CodeIgniter\Database\Seeder;
class DatabaseSeeder extends Seeder {
 public function run(){if($this->db->table('users')->countAllResults())return;
 $add=function($name,$email,$role,$number=null,$cohort=null,$advisor=null){$this->db->table('users')->insert(['name'=>$name,'email'=>$email,'role'=>$role,'password'=>password_hash('Akademika123!',PASSWORD_DEFAULT)]);$id=$this->db->insertID();if($number)$this->db->table('people')->insert(['id'=>$id,'number'=>$number,'program'=>'Teknik Informatika','cohort'=>$cohort,'advisor_id'=>$advisor]);return $id;};
 $add('Administrator Akademik','admin@akademika.test','admin');$d1=$add('Dr. Raka Pradana','dosen@akademika.test','dosen','D-26001');$d2=$add('Nadia Prameswari, M.Kom.','nadia@akademika.test','dosen','D-26002');$m1=$add('Alya Maheswari','mahasiswa@akademika.test','mahasiswa','M-26001',2025,$d1);$m2=$add('Rafi Adinata','rafi@akademika.test','mahasiswa','M-26002',2025,$d1);$m3=$add('Kirana Putri','kirana@akademika.test','mahasiswa','M-26003',2025,$d2);
 foreach([['IF301','Pemrograman Berbasis Kerangka Kerja',3,3,$d1,'Senin','08.00–10.30','IF-201'],['IF302','Sistem Basis Data',3,3,$d2,'Selasa','10.00–12.30','IF-203'],['IF303','Grafika Komputer',3,3,$d1,'Rabu','08.00–10.30','Lab Visual'],['IF304','Riset Operasi',3,3,$d2,'Kamis','13.00–15.30','IF-205'],['IF305','Rekayasa Perangkat Lunak',3,3,$d1,'Jumat','09.00–11.30','IF-202'],['IF201','Algoritma dan Struktur Data',4,2,$d2,'Senin','13.00–16.00','IF-204']] as $c){$this->db->table('courses')->insert(array_combine(['code','name','credits','semester','lecturer_id','day','slot','room'],$c)+['quota'=>35]);}
 $this->db->table('enrollments')->insertBatch([['student_id'=>$m1,'course_id'=>1,'period'=>'2026/2027 Ganjil','score'=>null],['student_id'=>$m1,'course_id'=>2,'period'=>'2026/2027 Ganjil','score'=>null],['student_id'=>$m2,'course_id'=>1,'period'=>'2026/2027 Ganjil','score'=>88],['student_id'=>$m3,'course_id'=>3,'period'=>'2026/2027 Ganjil','score'=>null],['student_id'=>$m1,'course_id'=>6,'period'=>'2025/2026 Genap','score'=>89]]);
 }
}
