<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SubjectTeacher extends Model
{
    use HasFactory;

    // ความสัมพันธ์กับ Teacher
    public function teacher()
    {
        return $this->belongsTo(Teacher::class, 'teacher_id', 'id');
    }

    // ความสัมพันธ์กับ Subject
    public function  group()
    {
        return $this->belongsTo(group::class, 'group_id', 'id');
    }

     public function subjects()
    {
        return $this->belongsTo(subjects::class, 'subject_id', 'id');
    }
}
