<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class CourseController extends Controller
{
    public function index()
    {
        return view('courses.index', ['courses' => Course::withCount('students')->orderBy('name')->paginate(15)]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'code' => ['required', 'string', 'max:20', 'unique:courses,code'],
            'name' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);
        Course::create($data);
        return back()->with('success', 'Course created.');
    }

    public function update(Request $request, Course $course)
    {
        $data = $request->validate([
            'code' => ['required', 'string', 'max:20', Rule::unique('courses', 'code')->ignore($course->id)],
            'name' => ['required', 'string', 'max:150'],
            'description' => ['nullable', 'string', 'max:1000'],
        ]);
        $course->update($data);
        return back()->with('success', 'Course updated.');
    }

    public function destroy(Course $course)
    {
        abort_if($course->students()->exists(), 422, 'Move or reassign the course students first.');
        $course->delete();
        return back()->with('success', 'Course deleted.');
    }
}
