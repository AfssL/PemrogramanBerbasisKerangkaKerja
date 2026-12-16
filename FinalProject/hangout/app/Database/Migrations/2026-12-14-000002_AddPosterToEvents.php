<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddPosterToEvents extends Migration
{
    public function up()
    {
        $this->forge->addColumn('events', [
            'poster' => ['type' => 'VARCHAR', 'constraint' => 100, 'null' => true, 'after' => 'quota'],
        ]);
    }

    public function down()
    {
        $this->forge->dropColumn('events', 'poster');
    }
}
