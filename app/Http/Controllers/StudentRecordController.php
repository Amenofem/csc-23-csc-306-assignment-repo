<?php

namespace App\Http\Controllers;

use App\Models\StudentRecord;
use Illuminate\Http\Request;

class StudentRecordController extends Controller
{
    // Show table of students (view.php equivalent)
    public function index()
    {
        $students = StudentRecord::latest()->paginate(10);
        return view('students.index', compact('students'));
    }

    // Show registration form
    public function create()
    {
        return view('students.create');
    }

    // "process.php" logic in Laravel style
    public function store(Request $request)
    {
        $data = $request->validate([
            'full_name'     => ['required', 'string', 'max:255'],
            'email'         => ['required', 'email', 'max:255', 'unique:student_records,email'],
            'department'    => ['required', 'string', 'max:255'],
            'matric_number' => ['required', 'string', 'max:50', 'unique:student_records,matric_number'],
        ]);

        StudentRecord::create($data);

        return redirect()
            ->route('students.index')
            ->with('success', 'Student registered successfully.');
    }

    // Extra credit: Delete
    public function destroy(StudentRecord $student)
    {
        $student->delete();

        return redirect()
            ->route('students.index')
            ->with('success', 'Student deleted.');
    }
}
