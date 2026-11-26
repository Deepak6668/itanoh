<?php

namespace App\Models;

use CodeIgniter\Model;

class PostModel extends Model
{
    protected $table = 'posts';

    protected $allowedFields = [
        'user_id',
        'post_img',
        'post_content',
        'post_like',
        'post_added'
    ];
}
?>