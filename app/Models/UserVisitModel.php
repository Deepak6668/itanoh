<?php

namespace App\Models;

use CodeIgniter\Model;

class UserVisitModel extends Model
{
    protected $table = 'user_visit';
    protected $allowedFields = ['ip', 'country', 'created_at'];
}
