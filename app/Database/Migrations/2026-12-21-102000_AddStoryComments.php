<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Safe additive migration only.
 * - Adds story_comment, story_comment.parent_id, story_comment_reaction.
 * - Does NOT rename/drop existing live tables or columns.
 */
class AddStoryComments extends Migration
{
    public function up()
    {
        if (!$this->db->tableExists('story_comment')) {
            $this->forge->addField([
                'id' => [
                    'type'           => 'INT',
                    'constraint'     => 10,
                    'unsigned'       => true,
                    'auto_increment' => true,
                ],
                'story_id' => [
                    'type'       => 'INT',
                    'constraint' => 10,
                    'unsigned'   => true,
                ],
                'user_id' => [
                    'type'       => 'INT',
                    'constraint' => 10,
                    'unsigned'   => true,
                ],
                'parent_id' => [
                    'type'       => 'INT',
                    'constraint' => 10,
                    'unsigned'   => true,
                    'null'       => true,
                    'default'    => null,
                ],
                'comment' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 500,
                ],
                'created_at' => [
                    'type' => 'DATETIME',
                    'null' => false,
                ],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addKey('story_id', false, false, 'idx_story_comment_story');
            $this->forge->addKey('user_id', false, false, 'idx_story_comment_user');
            $this->forge->addKey('parent_id', false, false, 'idx_story_comment_parent');
            $this->forge->createTable('story_comment', true, [
                'ENGINE'  => 'InnoDB',
                'COLLATE' => 'utf8mb4_unicode_ci',
            ]);
            $this->db->query('ALTER TABLE `story_comment` MODIFY `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP');
        } elseif (!$this->db->fieldExists('parent_id', 'story_comment')) {
            $this->forge->addColumn('story_comment', [
                'parent_id' => [
                    'type'       => 'INT',
                    'constraint' => 10,
                    'unsigned'   => true,
                    'null'       => true,
                    'default'    => null,
                    'after'      => 'user_id',
                ],
            ]);
            $this->db->query('ALTER TABLE `story_comment` ADD KEY `idx_story_comment_parent` (`parent_id`)');
        }

        if (!$this->db->tableExists('story_comment_reaction')) {
            $this->forge->addField([
                'id' => [
                    'type'           => 'INT',
                    'constraint'     => 10,
                    'unsigned'       => true,
                    'auto_increment' => true,
                ],
                'comment_id' => [
                    'type'       => 'INT',
                    'constraint' => 10,
                    'unsigned'   => true,
                ],
                'user_id' => [
                    'type'       => 'INT',
                    'constraint' => 10,
                    'unsigned'   => true,
                ],
                'emoji' => [
                    'type'       => 'VARCHAR',
                    'constraint' => 16,
                ],
                'created_at' => [
                    'type' => 'DATETIME',
                    'null' => false,
                ],
            ]);
            $this->forge->addKey('id', true);
            $this->forge->addUniqueKey(['comment_id', 'user_id'], 'uniq_story_cmt_user');
            $this->forge->addKey('comment_id', false, false, 'idx_story_cmt_react_comment');
            $this->forge->addKey('user_id', false, false, 'idx_story_cmt_react_user');
            $this->forge->createTable('story_comment_reaction', true, [
                'ENGINE'  => 'InnoDB',
                'COLLATE' => 'utf8mb4_unicode_ci',
            ]);
            $this->db->query('ALTER TABLE `story_comment_reaction` MODIFY `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP');
        }
    }

    public function down()
    {
        // Safe rollback of ONLY what this migration added.
        if ($this->db->tableExists('story_comment_reaction')) {
            $this->forge->dropTable('story_comment_reaction', true);
        }
        if ($this->db->tableExists('story_comment')) {
            $this->forge->dropTable('story_comment', true);
        }
    }
}
