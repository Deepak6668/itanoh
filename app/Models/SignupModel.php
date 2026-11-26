<?php

namespace App\Models;

use CodeIgniter\Model;

class SignupModel extends Model
{
    protected $table = 'users';

    protected $allowedFields = [
        'name',
        'email',
        'gender',
        'username',
        'phone',
        'country',
        'state',
        'city',
        'code',
        'password',
        'status',
        'added_date'
    ];
}
?>