<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        $students = Student::latest('id')->get();

        $editingStudent = null;

        if ($request->filled('edit')) {
            $editingStudent = Student::findOrFail($request->edit);
        }

        return view('home', compact('students', 'editingStudent'));
    }

    public function store(Request $request)
    {
        $data = $this->validateStudent($request);

        Student::create($data);

        return redirect()
            ->route('dashboard')
            ->with('success', 'Record added successfully.');
    }

    public function update(Request $request, Student $student)
    {
        $data = $this->validateStudent($request, $student);

        $student->update($data);

        return redirect()
            ->route('dashboard')
            ->with('success', 'Record updated successfully.');
    }

    public function destroy(Student $student)
    {
        $student->delete();

        return redirect()
            ->route('dashboard')
            ->with('success', 'Record deleted successfully.');
    }

    private function validateStudent(Request $request, ?Student $student = null): array
    {
        return $request->validate([
            'first_name' => 'required|string|max:50',
            'last_name' => 'required|string|max:50',
            'middle_initial' => 'nullable|alpha|size:1',
            'email' => [
                'required',
                'email',
                'max:100',
                Rule::unique('student_management', 'email')->ignore($student?->id),
            ],
            'gender' => 'required|in:Male,Female,Other',
            'birth_date' => 'required|date|before_or_equal:today',
            'course' => 'required|string|max:100',
        ]);
    }
}
