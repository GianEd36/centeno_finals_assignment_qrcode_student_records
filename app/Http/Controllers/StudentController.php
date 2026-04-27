<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $students = Student::when($search, function ($query) use ($search) {
            return $query->where('name', 'like', "%$search%")
                         ->orWhere('student_id', 'like', "%$search%");
        })->get()->map(function (Student $student) {
            $qrData = $student->makeHidden(['created_at', 'updated_at', 'id'])->toArray();
            $student->qr = QrCode::size(80)->generate(json_encode($qrData));
            return $student;
        });

        return view('students.index', compact('students'));
    }

    public function create()
    {
        return view('students.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'student_id' => 'required|unique:students',
            'name'       => 'required',
            'course'     => 'required',
            'year_level' => 'required',
            'status'     => 'required',
            'email'      => 'required|email',
        ]);

        Student::create($validated);

        return redirect()->route('students.index')->with('success', 'Student authorized and added to vault.');
    }

    public function show(Student $student)
    {
        $qrData = $student->makeHidden(['created_at', 'updated_at', 'id'])->toArray();
        $qr = QrCode::size(250)->generate(json_encode($qrData));

        return view('students.show', compact('student', 'qr'));
    }

    public function edit(Student $student)
    {
        return view('students.edit', compact('student'));
    }

    public function update(Request $request, Student $student)
    {
        $validated = $request->validate([
            'student_id' => 'required|unique:students,student_id,' . $student->id,
            'name'       => 'required',
            'course'     => 'required',
            'year_level' => 'required',
            'status'     => 'required',
            'email'      => 'required|email',
        ]);

        $student->update($validated);

        return redirect()->route('students.index')->with('success', 'Registry Updated.');
    }

    public function destroy(Student $student)
    {
        $student->delete();
        return redirect()->route('students.index')->with('success', 'Student record purged from vault.');
    }
}