<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Subjects extends Model
{
    use HasFactory;

    public function subjectteacher()
    {
        return $this->hasMany(SubjectTeacher::class, 'subject_id', 'id');
    }
}
