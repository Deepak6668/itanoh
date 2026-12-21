<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Safe additive migration only.
 * - Adds customer_order.notify_sent and customer_order.placed_at.
 * - Does NOT rename/drop existing live columns.
 */
class AddOrderNotifyAndPlacedAt extends Migration
{
    public function up()
    {
        if (!$this->db->tableExists('customer_order')) {
            return;
        }

        if (!$this->db->fieldExists('notify_sent', 'customer_order')) {
            $this->forge->addColumn('customer_order', [
                'notify_sent' => [
                    'type'       => 'TINYINT',
                    'constraint' => 1,
                    'null'       => false,
                    'default'    => 0,
                ],
            ]);
        }

        if (!$this->db->fieldExists('placed_at', 'customer_order')) {
            $this->forge->addColumn('customer_order', [
                'placed_at' => [
                    'type' => 'DATETIME',
                    'null' => true,
                    'default' => null,
                    'after' => 'transaction_id',
                ],
            ]);
            $this->db->query("UPDATE `customer_order` SET `placed_at` = `created_at` WHERE (`placed_at` IS NULL OR `placed_at` = '0000-00-00 00:00:00') AND `created_at` IS NOT NULL AND `created_at` <> '0000-00-00 00:00:00'");
        }
    }

    public function down()
    {
        // Additive policy: do not drop on live. Local rollback only if needed.
        if ($this->db->fieldExists('placed_at', 'customer_order')) {
            $this->forge->dropColumn('customer_order', 'placed_at');
        }
        if ($this->db->fieldExists('notify_sent', 'customer_order')) {
            $this->forge->dropColumn('customer_order', 'notify_sent');
        }
    }
}
