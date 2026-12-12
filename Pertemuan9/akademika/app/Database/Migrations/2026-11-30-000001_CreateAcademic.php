<?php
namespace App\Database\Migrations;
use CodeIgniter\Database\Migration;
class CreateAcademic extends Migration {
 public function up(){
 $this->db->query("CREATE TABLE users (id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,name VARCHAR(100) NOT NULL,email VARCHAR(160) NOT NULL UNIQUE,password VARCHAR(255) NOT NULL,role ENUM('admin','dosen','mahasiswa') NOT NULL) ENGINE=InnoDB");
 $this->db->query("CREATE TABLE people (id INT UNSIGNED PRIMARY KEY,number VARCHAR(35) NOT NULL UNIQUE,program VARCHAR(100) NOT NULL,cohort SMALLINT NULL,advisor_id INT UNSIGNED NULL,FOREIGN KEY(id) REFERENCES users(id) ON DELETE CASCADE,FOREIGN KEY(advisor_id) REFERENCES users(id) ON DELETE SET NULL) ENGINE=InnoDB");
 $this->db->query("CREATE TABLE courses (id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,code VARCHAR(20) NOT NULL UNIQUE,name VARCHAR(100) NOT NULL,credits TINYINT UNSIGNED NOT NULL,semester TINYINT UNSIGNED NOT NULL,lecturer_id INT UNSIGNED NOT NULL,quota SMALLINT UNSIGNED NOT NULL,day VARCHAR(15) NOT NULL,slot VARCHAR(40) NOT NULL,room VARCHAR(60) NOT NULL,FOREIGN KEY(lecturer_id) REFERENCES users(id)) ENGINE=InnoDB");
 $this->db->query("CREATE TABLE enrollments (id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,student_id INT UNSIGNED NOT NULL,course_id INT UNSIGNED NOT NULL,period VARCHAR(25) NOT NULL,score DECIMAL(5,2) NULL,UNIQUE(student_id,course_id,period),FOREIGN KEY(student_id) REFERENCES users(id),FOREIGN KEY(course_id) REFERENCES courses(id)) ENGINE=InnoDB");
 }
 public function down(){foreach(['enrollments','courses','people','users'] as $t)$this->forge->dropTable($t,true);}
}
