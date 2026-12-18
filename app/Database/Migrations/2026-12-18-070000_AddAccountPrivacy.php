<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Safe additive migration only.
 * - Adds users.account_privacy (public|private), default public.
 * - Does NOT rename/drop existing live columns.
 */
class AddAccountPrivacy extends Migration
{
    public function up()
    {
        if (!$this->db->fieldExists('account_privacy', 'users')) {
            $this->forge->addColumn('users', [
                'account_privacy' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 20,
                    'null'       => false,
                    'default'    => 'public',
                    'after'      => 'account_status',
                ],
            ]);
            $this->db->query("UPDATE `users` SET `account_privacy`='public' WHERE `account_privacy` IS NULL OR `account_privacy`=''");
        }
    }

    public function down()
    {
        // Additive policy: do not drop on live. Local rollback only if needed.
        if ($this->db->fieldExists('account_privacy', 'users')) {
            $this->forge->dropColumn('users', 'account_privacy');
        }
    }
}
