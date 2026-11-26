<?php

namespace App\Models;

use CodeIgniter\Model;

class CommentModel extends Model
{
    protected $table = 'post_comment';

    protected $allowedFields = [
        'post_id',
        'user_id',
        'post_img',
        'post_comment',
        'added_date'
    ];
}
?>