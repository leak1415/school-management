<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Subject extends Model
{
    public function teacherClassSubjects()
    {
        return $this->hasMany(TeacherClassSubject::class);
    }
}
