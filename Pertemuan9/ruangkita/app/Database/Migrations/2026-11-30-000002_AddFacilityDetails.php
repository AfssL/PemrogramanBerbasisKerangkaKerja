<?php
namespace App\Database\Migrations;
use CodeIgniter\Database\Migration;
class AddFacilityDetails extends Migration
{
    public function up() {
        $this->forge->addColumn('spaces', [
            'hours'=>['type'=>'VARCHAR','constraint'=>150,'null'=>true],
            'amenities'=>['type'=>'TEXT','null'=>true],
            'guidelines'=>['type'=>'TEXT','null'=>true],
            'source_url'=>['type'=>'VARCHAR','constraint'=>255,'null'=>true],
        ]);
    }
    public function down() { $this->forge->dropColumn('spaces',['hours','amenities','guidelines','source_url']); }
}
