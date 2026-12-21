<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Safe additive migration only.
 * - Adds product.seller_id, product.seller_type, product.approval_status.
 * - Does NOT rename/drop existing live columns.
 */
class AddMarketplaceSeller extends Migration
{
    public function up()
    {
        if (!$this->db->tableExists('product')) {
            return;
        }

        if (!$this->db->fieldExists('seller_id', 'product')) {
            $this->forge->addColumn('product', [
                'seller_id' => [
                    'type'       => 'INT',
                    'constraint' => 11,
                    'null'       => false,
                    'default'    => 0,
                    'after'      => 'id',
                ],
            ]);
        }

        if (!$this->db->fieldExists('seller_type', 'product')) {
            $this->forge->addColumn('product', [
                'seller_type' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 20,
                    'null'       => false,
                    'default'    => 'admin',
                    'after'      => 'seller_id',
                ],
            ]);
        }

        if (!$this->db->fieldExists('approval_status', 'product')) {
            $this->forge->addColumn('product', [
                'approval_status' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 20,
                    'null'       => false,
                    'default'    => 'approved',
                    'after'      => 'status',
                ],
            ]);
        }

        $this->db->query("UPDATE `product` SET `seller_id` = 0 WHERE `seller_id` IS NULL");
        $this->db->query("UPDATE `product` SET `seller_type` = 'admin' WHERE `seller_type` IS NULL OR `seller_type` = ''");
        $this->db->query("UPDATE `product` SET `approval_status` = 'approved' WHERE `approval_status` IS NULL OR `approval_status` = ''");
    }

    public function down()
    {
        // Additive policy: do not drop on live. Local rollback only if needed.
        if ($this->db->fieldExists('approval_status', 'product')) {
            $this->forge->dropColumn('product', 'approval_status');
        }
        if ($this->db->fieldExists('seller_type', 'product')) {
            $this->forge->dropColumn('product', 'seller_type');
        }
        if ($this->db->fieldExists('seller_id', 'product')) {
            $this->forge->dropColumn('product', 'seller_id');
        }
    }
}
