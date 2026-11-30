<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class PermissionDescription extends Model
{
    protected $table = 'permission_description';
    use SoftDeletes;
}
