<?php

namespace App\Models;

use CodeIgniter\Model;

class ChatModel extends Model
{
    protected $table = 'chats';

    protected $allowedFields = [
        'id',
        'sender_id',
        'receiver_id',
        'msg',
        'added_date'
    ];
}
?>