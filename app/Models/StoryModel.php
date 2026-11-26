<?php

namespace App\Models;

use CodeIgniter\Model;

class StoryModel extends Model
{
    protected $table = 'stories';

    protected $allowedFields = [
        'user_id',
        'content',
        'thumbnail',
        'type',
        'bg_color',
        'font_style',
        'created_at',
        'expires_at'
    ];
}
?>