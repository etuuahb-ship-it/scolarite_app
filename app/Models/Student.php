<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $fillable = ['matricule', 'name', 'group', 'exam', 'cc', 'status'];
    protected $casts = ['exam' => 'float', 'cc' => 'float'];

    public function logs()
    {
        return $this->hasMany(GradeLog::class);
    }
}
