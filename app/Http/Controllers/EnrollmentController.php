<?php

namespace App\Http\Controllers;

use App\Models\{Student, Course, Enrollment};
use Illuminate\Http\Request;

class EnrollmentController extends Controller
{
   public function index()
{
    $students = Student::all();
    $courses = Course::all();
    $enrollments = Enrollment::with(['student', 'course'])->latest()->get();

    // Tính tổng tín chỉ cho mỗi sinh viên để hiển thị ở bảng dưới cùng
    $studentCredits = Student::withSum('courses as total_credits', 'credits')->get();

    return view('enrollments.index', compact('students', 'courses', 'enrollments', 'studentCredits'));
}

    // Chức năng: Thêm môn học
    public function storeCourse(Request $request)
    {
        Course::create($request->validate([
            'name' => 'required',
            'credits' => 'required|integer|min:1'
        ]));
        return back()->with('success', 'Đã thêm môn học mới!');
    }

    // Chức năng: Đăng ký môn (Check trùng & Max 18 tín)
    public function storeEnroll(Request $request)
    {
        $studentId = $request->student_id;
        $courseId = $request->course_id;

        // 1. Check trùng
        if (Enrollment::where('student_id', $studentId)->where('course_id', $courseId)->exists()) {
            return back()->with('error', 'Môn này bro đã đăng ký rồi!');
        }

        // 2. Check tổng tín chỉ
        $currentSum = Enrollment::where('student_id', $studentId)
            ->join('courses', 'enrollments.course_id', '=', 'courses.id')
            ->sum('courses.credits');
        
        $course = Course::findOrFail($courseId);

        if (($currentSum + $course->credits) > 18) {
            return back()->with('error', 'Không thể đăng ký! Tổng tín chỉ sẽ vượt quá 18.');
        }

        Enrollment::create(['student_id' => $studentId, 'course_id' => $courseId]);
        return back()->with('success', 'Đăng ký thành công!');
    }
}