<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

/**
 * Safe additive migration only.
 * - Does NOT rename/drop existing live tables or columns.
 * - Adds: post_comment.parent_id, comment_reaction, story_reaction.
 */
class AddCommentStoryReactions extends Migration
{
    public function up()
    {
        // post_comment.parent_id (for Instagram-style replies)
        if (!$this->db->fieldExists('parent_id', 'post_comment')) {
            $this->forge->addColumn('post_comment', [
                'parent_id' => [
                    'type'       => 'INT',
                    'constraint' => 10,
                    'unsigned'   => true,
                    'null'       => true,
                    'default'    => null,
                    'after'      => 'post_id',
                ],
            ]);
            $this->db->query('ALTER TABLE `post_comment` ADD KEY `idx_post_comment_parent` (`parent_id`)');
        }

        // comment_reaction (emoji reactions on comments)
        if (!$this->db->tableExists('comment_reaction')) {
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
            $this->forge->addUniqueKey(['comment_id', 'user_id'], 'uniq_comment_user');
            $this->forge->addKey('comment_id', false, false, 'idx_comment_reaction_comment');
            $this->forge->addKey('user_id', false, false, 'idx_comment_reaction_user');
            $this->forge->createTable('comment_reaction', true, [
                'ENGINE'  => 'InnoDB',
                'COLLATE' => 'utf8mb4_unicode_ci',
            ]);
            // Default timestamp (Forge DATETIME default can vary by driver)
            $this->db->query('ALTER TABLE `comment_reaction` MODIFY `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP');
        }

        // story_reaction (emoji reactions on stories)
        if (!$this->db->tableExists('story_reaction')) {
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
            $this->forge->addUniqueKey(['story_id', 'user_id'], 'uniq_story_user');
            $this->forge->addKey('story_id', false, false, 'idx_story_reaction_story');
            $this->forge->addKey('user_id', false, false, 'idx_story_reaction_user');
            $this->forge->createTable('story_reaction', true, [
                'ENGINE'  => 'InnoDB',
                'COLLATE' => 'utf8mb4_unicode_ci',
            ]);
            $this->db->query('ALTER TABLE `story_reaction` MODIFY `created_at` DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP');
        }
    }

    public function down()
    {
        // Safe rollback of ONLY what this migration added.
        if ($this->db->tableExists('story_reaction')) {
            $this->forge->dropTable('story_reaction', true);
        }
        if ($this->db->tableExists('comment_reaction')) {
            $this->forge->dropTable('comment_reaction', true);
        }
        if ($this->db->fieldExists('parent_id', 'post_comment')) {
            $this->forge->dropColumn('post_comment', 'parent_id');
        }
    }
}
