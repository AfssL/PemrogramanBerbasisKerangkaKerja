<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateTiketinTables extends Migration
{
    public function up()
    {
        // 1. roles
        $this->forge->addField([
            'id'          => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'role_name'   => ['type' => 'VARCHAR', 'constraint' => 30, 'unique' => true],
            'description' => ['type' => 'VARCHAR', 'constraint' => 150, 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('roles', true);

        // 2. users
        $this->forge->addField([
            'id'         => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'role_id'    => ['type' => 'INT', 'unsigned' => true],
            'name'       => ['type' => 'VARCHAR', 'constraint' => 100],
            'email'      => ['type' => 'VARCHAR', 'constraint' => 120, 'unique' => true],
            'password'   => ['type' => 'VARCHAR', 'constraint' => 255],
            'phone'      => ['type' => 'VARCHAR', 'constraint' => 25, 'null' => true],
            'status'     => ['type' => 'ENUM', 'constraint' => ['Active', 'Inactive'], 'default' => 'Active'],
            'created_at' => ['type' => 'DATETIME', 'null' => true],
            'updated_at' => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('role_id', 'roles', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->createTable('users', true);

        // 3. event_categories
        $this->forge->addField([
            'id'            => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'category_name' => ['type' => 'VARCHAR', 'constraint' => 80],
            'description'   => ['type' => 'VARCHAR', 'constraint' => 200, 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('event_categories', true);

        // 4. events
        $this->forge->addField([
            'id'           => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'organizer_id' => ['type' => 'INT', 'unsigned' => true],
            'category_id'  => ['type' => 'INT', 'unsigned' => true],
            'event_name'   => ['type' => 'VARCHAR', 'constraint' => 150],
            'slug'         => ['type' => 'VARCHAR', 'constraint' => 180, 'unique' => true],
            'description'  => ['type' => 'TEXT', 'null' => true],
            'poster'       => ['type' => 'VARCHAR', 'constraint' => 255, 'null' => true],
            'event_date'   => ['type' => 'DATE'],
            'start_time'   => ['type' => 'TIME'],
            'end_time'     => ['type' => 'TIME'],
            'venue'        => ['type' => 'VARCHAR', 'constraint' => 150],
            'address'      => ['type' => 'TEXT', 'null' => true],
            'status'       => ['type' => 'ENUM', 'constraint' => ['Draft', 'Published', 'Archived'], 'default' => 'Published'],
            'created_at'   => ['type' => 'DATETIME', 'null' => true],
            'updated_at'   => ['type' => 'DATETIME', 'null' => true],
            'deleted_at'   => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('organizer_id', 'users', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->addForeignKey('category_id', 'event_categories', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->createTable('events', true);

        // 5. ticket_categories
        $this->forge->addField([
            'id'            => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'event_id'      => ['type' => 'INT', 'unsigned' => true],
            'ticket_name'   => ['type' => 'VARCHAR', 'constraint' => 80],
            'price'         => ['type' => 'DECIMAL', 'constraint' => '12,2'],
            'quota'         => ['type' => 'INT', 'unsigned' => true],
            'reserved_qty'  => ['type' => 'INT', 'unsigned' => true, 'default' => 0],
            'sold_qty'      => ['type' => 'INT', 'unsigned' => true, 'default' => 0],
            'max_per_order' => ['type' => 'INT', 'unsigned' => true, 'default' => 4],
            'sale_start'    => ['type' => 'DATETIME', 'null' => true],
            'sale_end'      => ['type' => 'DATETIME', 'null' => true],
            'status'        => ['type' => 'ENUM', 'constraint' => ['Active', 'Inactive'], 'default' => 'Active'],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('event_id', 'events', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('ticket_categories', true);

        // 6. bookings
        $this->forge->addField([
            'id'           => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'booking_code' => ['type' => 'VARCHAR', 'constraint' => 30, 'unique' => true],
            'user_id'      => ['type' => 'INT', 'unsigned' => true],
            'event_id'     => ['type' => 'INT', 'unsigned' => true],
            'booking_date' => ['type' => 'DATETIME'],
            'subtotal'     => ['type' => 'DECIMAL', 'constraint' => '12,2'],
            'admin_fee'    => ['type' => 'DECIMAL', 'constraint' => '12,2', 'default' => 5000],
            'discount'     => ['type' => 'DECIMAL', 'constraint' => '12,2', 'default' => 0],
            'total_amount' => ['type' => 'DECIMAL', 'constraint' => '12,2'],
            'status'       => ['type' => 'ENUM', 'constraint' => ['Pending', 'Paid', 'Expired', 'Cancelled', 'Refunded'], 'default' => 'Pending'],
            'expired_at'   => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('user_id', 'users', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->addForeignKey('event_id', 'events', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->createTable('bookings', true);

        // 7. booking_items
        $this->forge->addField([
            'id'                 => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'booking_id'         => ['type' => 'INT', 'unsigned' => true],
            'ticket_category_id' => ['type' => 'INT', 'unsigned' => true],
            'quantity'           => ['type' => 'INT', 'unsigned' => true],
            'unit_price'         => ['type' => 'DECIMAL', 'constraint' => '12,2'],
            'subtotal'           => ['type' => 'DECIMAL', 'constraint' => '12,2'],
            'attendee_name'      => ['type' => 'VARCHAR', 'constraint' => 100],
            'attendee_email'     => ['type' => 'VARCHAR', 'constraint' => 120],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('booking_id', 'bookings', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('ticket_category_id', 'ticket_categories', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->createTable('booking_items', true);

        // 8. payments
        $this->forge->addField([
            'id'                => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'booking_id'        => ['type' => 'INT', 'unsigned' => true],
            'payment_reference' => ['type' => 'VARCHAR', 'constraint' => 80, 'unique' => true],
            'payment_method'    => ['type' => 'VARCHAR', 'constraint' => 50],
            'amount'            => ['type' => 'DECIMAL', 'constraint' => '12,2'],
            'payment_status'    => ['type' => 'ENUM', 'constraint' => ['Pending', 'Paid', 'Failed', 'Expired', 'Refunded'], 'default' => 'Pending'],
            'paid_at'           => ['type' => 'DATETIME', 'null' => true],
            'created_at'        => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('booking_id', 'bookings', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('payments', true);

        // 9. e_tickets
        $this->forge->addField([
            'id'              => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'booking_item_id' => ['type' => 'INT', 'unsigned' => true],
            'ticket_code'     => ['type' => 'VARCHAR', 'constraint' => 40, 'unique' => true],
            'attendee_name'   => ['type' => 'VARCHAR', 'constraint' => 100],
            'attendee_email'  => ['type' => 'VARCHAR', 'constraint' => 120],
            'qr_token'        => ['type' => 'VARCHAR', 'constraint' => 64, 'unique' => true],
            'status'          => ['type' => 'ENUM', 'constraint' => ['Valid', 'Used', 'Cancelled'], 'default' => 'Valid'],
            'issued_at'       => ['type' => 'DATETIME', 'null' => true],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('booking_item_id', 'booking_items', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('e_tickets', true);

        // 10. check_ins
        $this->forge->addField([
            'id'           => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'e_ticket_id'  => ['type' => 'INT', 'unsigned' => true],
            'officer_id'   => ['type' => 'INT', 'unsigned' => true],
            'checkin_time' => ['type' => 'DATETIME'],
            'status'       => ['type' => 'VARCHAR', 'constraint' => 30, 'default' => 'Success'],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('e_ticket_id', 'e_tickets', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('officer_id', 'users', 'id', 'CASCADE', 'RESTRICT');
        $this->forge->createTable('check_ins', true);

        // 11. payment_logs
        $this->forge->addField([
            'id'               => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'payment_id'       => ['type' => 'INT', 'unsigned' => true],
            'gateway_event_id' => ['type' => 'VARCHAR', 'constraint' => 80],
            'payload'          => ['type' => 'TEXT'],
            'signature_valid'  => ['type' => 'TINYINT', 'constraint' => 1, 'default' => 0],
            'processed_at'     => ['type' => 'DATETIME'],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('payment_id', 'payments', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('payment_logs', true);

        // 12. activity_logs
        $this->forge->addField([
            'id'          => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'user_id'     => ['type' => 'INT', 'unsigned' => true, 'null' => true],
            'activity'    => ['type' => 'VARCHAR', 'constraint' => 80],
            'description' => ['type' => 'TEXT'],
            'ip_address'  => ['type' => 'VARCHAR', 'constraint' => 45, 'null' => true],
            'created_at'  => ['type' => 'DATETIME'],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->createTable('activity_logs', true);

        // 13. event_officers
        $this->forge->addField([
            'id'          => ['type' => 'INT', 'unsigned' => true, 'auto_increment' => true],
            'event_id'    => ['type' => 'INT', 'unsigned' => true],
            'officer_id'  => ['type' => 'INT', 'unsigned' => true],
            'assigned_at' => ['type' => 'DATETIME'],
        ]);
        $this->forge->addKey('id', true);
        $this->forge->addForeignKey('event_id', 'events', 'id', 'CASCADE', 'CASCADE');
        $this->forge->addForeignKey('officer_id', 'users', 'id', 'CASCADE', 'CASCADE');
        $this->forge->createTable('event_officers', true);
    }

    public function down()
    {
        $tables = [
            'event_officers', 'activity_logs', 'payment_logs', 'check_ins', 'e_tickets',
            'payments', 'booking_items', 'bookings', 'ticket_categories', 'events',
            'event_categories', 'users', 'roles'
        ];
        foreach ($tables as $t) {
            $this->forge->dropTable($t, true);
        }
    }
}
