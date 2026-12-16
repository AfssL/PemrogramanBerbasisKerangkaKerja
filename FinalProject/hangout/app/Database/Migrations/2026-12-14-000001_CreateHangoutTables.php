<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;
use CodeIgniter\Database\RawSql;

class CreateHangoutTables extends Migration
{
    public function up()
    {
        $id   = ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true];
        $fk   = ['type' => 'INT', 'unsigned' => true];
        $time = ['type' => 'DATETIME', 'null' => true];

        $this->forge->addField([
            'id'         => $id,
            'name'       => ['type' => 'VARCHAR', 'constraint' => 100],
            'email'      => ['type' => 'VARCHAR', 'constraint' => 150],
            'password'   => ['type' => 'VARCHAR', 'constraint' => 255],
            'role'       => ['type' => 'ENUM', 'constraint' => ['admin', 'user'], 'default' => 'user'],
            'created_at' => $time,
            'updated_at' => $time,
        ]);
        $this->forge->addPrimaryKey('id')->addUniqueKey('email');
        $this->forge->createTable('users', false, ['ENGINE' => 'InnoDB']);

        $this->forge->addField([
            'id'         => $id,
            'name'       => ['type' => 'VARCHAR', 'constraint' => 80],
            'created_at' => $time,
            'updated_at' => $time,
        ]);
        $this->forge->addPrimaryKey('id')->addUniqueKey('name');
        $this->forge->createTable('categories', false, ['ENGINE' => 'InnoDB']);

        $this->forge->addField([
            'id'          => $id,
            'name'        => ['type' => 'VARCHAR', 'constraint' => 100],
            'description' => ['type' => 'TEXT'],
            'created_at'  => $time,
            'updated_at'  => $time,
        ]);
        $this->forge->addPrimaryKey('id')->addUniqueKey('name');
        $this->forge->createTable('communities', false, ['ENGINE' => 'InnoDB']);

        $this->forge->addField([
            'id'           => $id,
            'community_id' => $fk,
            'category_id'  => $fk,
            'title'        => ['type' => 'VARCHAR', 'constraint' => 150],
            'description'  => ['type' => 'TEXT'],
            'location'     => ['type' => 'VARCHAR', 'constraint' => 150],
            'event_date'   => ['type' => 'DATETIME'],
            'quota'        => ['type' => 'INT', 'unsigned' => true],
            'created_at'   => $time,
            'updated_at'   => $time,
        ]);
        $this->forge->addPrimaryKey('id')->addKey('event_date');
        $this->forge->addForeignKey('community_id', 'communities', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->addForeignKey('category_id', 'categories', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->createTable('events', false, ['ENGINE' => 'InnoDB']);

        $this->forge->addField([
            'id'         => $id,
            'event_id'   => $fk,
            'user_id'    => $fk,
            'attendance' => ['type' => 'ENUM', 'constraint' => ['terdaftar', 'hadir', 'absen'], 'default' => 'terdaftar'],
            'created_at' => ['type' => 'DATETIME', 'default' => new RawSql('CURRENT_TIMESTAMP')],
        ]);
        $this->forge->addPrimaryKey('id')->addUniqueKey(['event_id', 'user_id']);
        $this->forge->addForeignKey('event_id', 'events', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('registrations', false, ['ENGINE' => 'InnoDB']);
    }

    public function down()
    {
        foreach (['registrations', 'events', 'communities', 'categories', 'users'] as $table) {
            $this->forge->dropTable($table, true);
        }
    }
}
