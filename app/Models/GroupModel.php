<?php

namespace App\Models;

use CodeIgniter\Model;

class GroupModel extends Model
{
    protected $table = 'groups';
    protected $primaryKey = 'group_id';
    protected $allowedFields = [
       'group_admin',
       'group_name',
       'group_description',
       'group_cover',
       'cover',
       'group_type',
       'can_post',
       'created_at'
    ];
}
?>