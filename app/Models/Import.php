<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Import extends Model
{
    protected $fillable = ['user_id', 'module', 'department', 'program', 'semester', 'exam_date', 'file_name', 'path'];
}
