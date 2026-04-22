<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;

class StudentController extends Controller
{
    public function index()
    {
        $students = Student::all();
        return view('students.index', compact('students'));
    }

    public function create()
    {
        return view('students.create');
    }

public function store(Request $request)
{
    $validated = $request->validate([
        'name' => 'required|string|max:100',
        'address' => 'required|string|max:100',
        'age' => 'required|integer|min:1|max:100',
    ]);

    Student::create($validated);

    return redirect()->route('students.index');
}
    public function show($id)
    {
        $student = Student::findOrFail($id);
        return view('students.show', compact('student'));
    }

    public function edit($id)
    {
        $student = Student::findOrFail($id);
        return view('students.edit', compact('student'));
    }

    public function update(Request $request, $id)
    {
        $student = Student::findOrFail($id);

        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'address' => 'required|string|max:100',
            'age' => 'required|integer|max:100',
        ]);

        $student->update($validated);

        return redirect()->route('students.index');
    }

    public function destroy(student $student)
    {
        $student->delete();
        return redirect()->route('students.index');
    }
}