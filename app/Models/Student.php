<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Student extends Model
{
    protected $fillable = ['name', 'major', 'email'];

    // Quan hệ để tính tổng tín chỉ cho trang /enrollments
    public function courses() {
        return $this->belongsToMany(Course::class, 'enrollments', 'student_id', 'course_id');
    }
}