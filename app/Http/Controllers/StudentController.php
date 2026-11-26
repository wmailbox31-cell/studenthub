<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class StudentController extends Controller
{
    public function index(Request $request)
    {
        $students = Student::with('course')
            ->search(trim((string) $request->query('q')))
            ->when($request->filled('course_id'), fn ($q) =>
                $q->where('course_id', $request->integer('course_id')))
            ->when($request->filled('status'), fn ($q) =>
                $q->where('status', $request->query('status')))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('students.index', [
            'students' => $students,
            'courses' => Course::orderBy('name')->get(),
        ]);
    }

    public function show(Student $student)
    {
        return view('students.show', $student->load('course'));
    }

    public function create()
    {
        return view('students.create', ['student' => new Student(), 'courses' => Course::orderBy('name')->get()]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        $data['registration_number'] = $this->newRegistrationNumber();

        if ($request->hasFile('photo')) {
            $data['photo_path'] = $request->file('photo')->store('students', 'public');
        }

        unset($data['photo']);
        $student = Student::create($data);

        return redirect()->route('students.show', $student)->with('success', 'Student created successfully.');
    }

    public function edit(Student $student)
    {
        return view('students.edit', ['student' => $student, 'courses' => Course::orderBy('name')->get()]);
    }

    public function update(Request $request, Student $student)
    {
        $data = $this->validated($request, $student);
        if ($request->hasFile('photo')) {
            if ($student->photo_path) Storage::disk('public')->delete($student->photo_path);
            $data['photo_path'] = $request->file('photo')->store('students', 'public');
        }
        unset($data['photo']);

        $student->update($data);

        return redirect()->route('students.show', $student)->with('success', 'Student updated successfully.');
    }

    public function destroy(Student $student)
    {
        $student->delete();
        return redirect()->route('students.index')->with('success', 'Student moved to trash.');
    }

    public function trashed()
    {
        return view('students.trashed', ['students' => Student::onlyTrashed()->with('course')->latest()->paginate(12)]);
    }

    public function restore(int $id)
    {
        Student::onlyTrashed()->findOrFail($id)->restore();
        return back()->with('success', 'Student restored.');
    }

    public function forceDelete(int $id)
    {
        $student = Student::onlyTrashed()->findOrFail($id);
        if ($student->photo_path) Storage::disk('public')->delete($student->photo_path);
        $student->forceDelete();
        return back()->with('success', 'Student permanently deleted.');
    }

    private function validated(Request $request, ?Student $student = null): array
    {
        return $request->validate([
            'first_name' => ['required', 'string', 'max:100'],
            'last_name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:190', Rule::unique('students', 'email')->ignore($student?->id)],
            'phone' => ['nullable', 'string', 'max:30'],
            'gender' => ['nullable', Rule::in(['male', 'female', 'other'])],
            'date_of_birth' => ['nullable', 'date', 'before:today'],
            'address' => ['nullable', 'string', 'max:1000'],
            'course_id' => ['required', 'exists:courses,id'],
            'status' => ['required', Rule::in(['active', 'deferred', 'graduated'])],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);
    }

    private function newRegistrationNumber(): string
    {
        do {
            $number = 'SH'.now()->format('Y').str_pad((string) random_int(1, 999999), 6, '0', STR_PAD_LEFT);
        } while (Student::withTrashed()->where('registration_number', $number)->exists());

        return $number;
    }
}
