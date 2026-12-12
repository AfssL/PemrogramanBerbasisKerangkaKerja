<?php
namespace App\Database\Migrations;
use CodeIgniter\Database\Migration;
class CreateStore extends Migration {
 public function up(){foreach([
 "CREATE TABLE users (id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,name VARCHAR(100) NOT NULL,email VARCHAR(160) NOT NULL UNIQUE,password VARCHAR(255) NOT NULL,role ENUM('admin','customer') NOT NULL) ENGINE=InnoDB",
 "CREATE TABLE categories (id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,name VARCHAR(80) NOT NULL UNIQUE) ENGINE=InnoDB",
 "CREATE TABLE products (id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,category_id INT UNSIGNED NOT NULL,name VARCHAR(120) NOT NULL,description TEXT NOT NULL,price INT UNSIGNED NOT NULL,stock INT UNSIGNED NOT NULL,image VARCHAR(200) NULL,FOREIGN KEY(category_id) REFERENCES categories(id)) ENGINE=InnoDB",
 "CREATE TABLE orders (id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,user_id INT UNSIGNED NOT NULL,recipient VARCHAR(100) NOT NULL,phone VARCHAR(30) NOT NULL,address TEXT NOT NULL,total BIGINT UNSIGNED NOT NULL,status ENUM('pending','processing','shipped','completed','cancelled') NOT NULL DEFAULT 'pending',created_at DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,FOREIGN KEY(user_id) REFERENCES users(id)) ENGINE=InnoDB",
 "CREATE TABLE order_items (id INT UNSIGNED AUTO_INCREMENT PRIMARY KEY,order_id INT UNSIGNED NOT NULL,product_id INT UNSIGNED NOT NULL,name VARCHAR(120) NOT NULL,quantity INT UNSIGNED NOT NULL,price INT UNSIGNED NOT NULL,FOREIGN KEY(order_id) REFERENCES orders(id),FOREIGN KEY(product_id) REFERENCES products(id)) ENGINE=InnoDB"] as $sql)$this->db->query($sql);}
 public function down(){foreach(['order_items','orders','products','categories','users'] as $t)$this->forge->dropTable($t,true);}
}
