<?php
namespace App\Database\Migrations;
use CodeIgniter\Database\Migration;
class CreateRuangKita extends Migration
{
    public function up() {
        $this->forge->addField([
            'id'=>['type'=>'INT','unsigned'=>true,'auto_increment'=>true],
            'name'=>['type'=>'VARCHAR','constraint'=>120], 'email'=>['type'=>'VARCHAR','constraint'=>150],
            'password'=>['type'=>'VARCHAR','constraint'=>255], 'role'=>['type'=>'VARCHAR','constraint'=>15],
        ]);
        $this->forge->addKey('id',true); $this->forge->addUniqueKey('email'); $this->forge->createTable('users');
        $this->forge->addField([
            'id'=>['type'=>'INT','unsigned'=>true,'auto_increment'=>true],
            'name'=>['type'=>'VARCHAR','constraint'=>120], 'category'=>['type'=>'VARCHAR','constraint'=>40],
            'location'=>['type'=>'VARCHAR','constraint'=>120], 'capacity'=>['type'=>'INT','unsigned'=>true],
            'status'=>['type'=>'VARCHAR','constraint'=>30], 'description'=>['type'=>'TEXT'],
            'photo'=>['type'=>'VARCHAR','constraint'=>255,'null'=>true],
            'created_at'=>['type'=>'DATETIME','null'=>true], 'updated_at'=>['type'=>'DATETIME','null'=>true],
        ]);
        $this->forge->addKey('id',true); $this->forge->createTable('spaces');
    }
    public function down() { $this->forge->dropTable('spaces'); $this->forge->dropTable('users'); }
}
