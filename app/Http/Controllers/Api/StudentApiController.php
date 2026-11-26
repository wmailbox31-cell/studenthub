<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\StudentResource;
use App\Models\Student;
use Illuminate\Http\Request;

class StudentApiController extends Controller
{
    public function index(Request $request)
    {
        $students = Student::with('course')
            ->search(trim((string) $request->query('q')))
            ->when($request->filled('course_id'), fn ($q) => $q->where('course_id', $request->integer('course_id')))
            ->paginate(min(max($request->integer('per_page', 15), 1), 100));

        return StudentResource::collection($students);
    }

    public function show(Student $student)
    {
        return new StudentResource($student->load('course'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'registration_number' => ['required', 'string', 'max:40', 'unique:students,registration_number'],
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:190', 'unique:students,email'],
            'phone' => ['nullable', 'string', 'max:30'],
            'gender' => ['nullable', 'in:male,female,other'],
            'date_of_birth' => ['nullable', 'date'],
            'address' => ['nullable', 'string'],
            'course_id' => ['required', 'exists:courses,id'],
            'status' => ['required', 'in:active,deferred,graduated'],
        ]);
        $student = Student::create($data);
        return (new StudentResource($student->load('course')))->response()->setStatusCode(201);
    }

    public function update(Request $request, Student $student)
    {
        $data = $request->validate([
            'first_name' => ['sometimes', 'required', 'string', 'max:100'],
            'last_name' => ['sometimes', 'required', 'string', 'max:100'],
            'email' => ['sometimes', 'required', 'email', 'max:190', 'unique:students,email,'.$student->id],
            'phone' => ['nullable', 'string', 'max:30'],
            'gender' => ['nullable', 'in:male,female,other'],
            'date_of_birth' => ['nullable', 'date'],
            'address' => ['nullable', 'string'],
            'course_id' => ['sometimes', 'required', 'exists:courses,id'],
            'status' => ['sometimes', 'required', 'in:active,deferred,graduated'],
        ]);
        $student->update($data);
        return new StudentResource($student->fresh('course'));
    }

    public function destroy(Student $student)
    {
        $student->delete();
        return response()->json(['message' => 'Student deleted.']);
    }
}
