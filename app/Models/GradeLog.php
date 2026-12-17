<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class GradeLog extends Model
{
    protected $fillable = ['user_id', 'action'];
}
