<?php

namespace App\Http\Controllers; // Dòng này cực kỳ quan trọng, không được thiếu

use App\Models\Student;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    // Hiển thị danh sách sinh viên
    public function index(Request $request)
    {
        $query = Student::query();

        // Tìm kiếm theo tên nếu có
        if ($request->has('search')) {
            $query->where('name', 'like', '%' . $request->search . '%');
        }

        $students = $query->latest()->paginate(10);
        return view('students.index', compact('students'));
    }

    // Form tạo mới sinh viên
    public function create()
    {
        return view('students.create');
    }

    // Lưu sinh viên vào DB
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'major' => 'required|string',
            'email' => 'required|email|unique:students,email'
        ]);

        Student::create($request->all());

        return redirect()->route('students.index')->with('success', 'Thêm sinh viên thành công!');
    }

    // Form chỉnh sửa
    public function edit(Student $student)
    {
        return view('students.edit', compact('student'));
    }

    // Cập nhật thông tin
    public function update(Request $request, Student $student)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'major' => 'required|string',
            'email' => 'required|email|unique:students,email,' . $student->id
        ]);

        $student->update($request->all());

        return redirect()->route('students.index')->with('success', 'Cập nhật thành công!');
    }

    // Xóa sinh viên
    public function destroy(Student $student)
    {
        $student->delete();
        return redirect()->route('students.index')->with('success', 'Đã xóa sinh viên.');
    }
}