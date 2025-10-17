<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory; 
use Illuminate\Database\Eloquent\Model;

class Group extends Model
{
    use HasFactory;
    

     public function students()
    {

        return $this->hasMany(Teacher::class, 'group_id', 'id');

    }
    // กำหนดความสัมพันธ์กับ Student
    public function subjectteacher()

    {

        return $this->hasMany(SubjectTeacher::class, 'group_id', 'id');
    }
}
