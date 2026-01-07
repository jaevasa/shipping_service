<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class CreateShippingsTable extends Migration
{
    public function up()
    {
        $this->forge->addField([
            'shipping_id' => [
                'type' => 'VARCHAR',
                'constraint' => 10,
                'unique' => true,
            ],
            'order_id' => [
                'type' => 'VARCHAR',
                'constraint' => 10,
            ],
            'status' => [
                'type' => 'ENUM',
                'constraint' => ['CREATED', 'IN_DELIVERY', 'DELIVERED', 'CANCELLED'],
                'default' => 'CREATED',
            ],
            'estimated_days' => [
                'type' => 'INT',
                'constraint' => 3,
            ],
            'cost' => [
                'type' => 'INT',
                'constraint' => 11,
            ],
        ]);
        $this->forge->addKey('shipping_id', true);
        $this->forge->createTable('shippings');
    }

    public function down()
    {
        //
    }
}
