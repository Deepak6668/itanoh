<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Safe additive migration only.
 * - Adds story_removed so chat can explain deleted/expired stories.
 * - Does NOT rename/drop existing live tables or columns.
 */
class AddStoryRemoved extends Migration
{
    public function up()
    {
        if ($this->db->tableExists('story_removed')) {
            return;
        }

        $this->forge->addField([
            'story_id' => [
                'type'       => 'INT',
                'constraint' => 10,
                'unsigned'   => true,
            ],
            'user_id' => [
                'type'       => 'INT',
                'constraint' => 10,
                'unsigned'   => true,
                'default'    => 0,
            ],
            'reason' => [
                'type'       => 'VARCHAR',
                'constraint' => 20,
                'default'    => 'deleted',
            ],
            'expires_at' => [
                'type' => 'DATETIME',
                'null' => true,
                'default' => null,
            ],
            'removed_at' => [
                'type' => 'DATETIME',
                'null' => false,
            ],
        ]);
        $this->forge->addKey('story_id', true);
        $this->forge->createTable('story_removed', true, [
            'ENGINE'  => 'InnoDB',
            'COLLATE' => 'utf8mb4_unicode_ci',
        ]);
        $this->db->query('ALTER TABLE `story_removed` MODIFY `removed_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP');
    }

    public function down()
    {
        // Safe rollback of ONLY what this migration added.
        if ($this->db->tableExists('story_removed')) {
            $this->forge->dropTable('story_removed', true);
        }
    }
}
