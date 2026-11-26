@extends('layouts.app')
@section('title','Courses')
@section('content')
<h1 class="text-3xl font-black">Course management</h1>
<div class="surface mt-6 rounded-2xl border bg-white p-6"><h2 class="font-bold">Add course</h2><form method="POST" action="{{ route('courses.store') }}" class="mt-3 grid gap-3 md:grid-cols-3">@csrf<input name="code" placeholder="Course code" required class="rounded-lg border p-3"><input name="name" placeholder="Course name" required class="rounded-lg border p-3"><input name="description" placeholder="Description" class="rounded-lg border p-3"><button class="rounded-lg bg-indigo-600 p-3 font-bold text-white md:col-span-3">Add course</button></form></div>
<div class="surface mt-6 overflow-x-auto rounded-2xl border bg-white p-5"><table class="w-full text-left"><thead><tr><th class="p-3">Code</th><th class="p-3">Course</th><th class="p-3">Students</th><th class="p-3">Delete</th></tr></thead><tbody>@foreach($courses as $course)<tr class="border-t"><td class="p-3">{{ $course->code }}</td><td class="p-3">{{ $course->name }}</td><td class="p-3">{{ $course->students_count }}</td><td class="p-3"><form method="POST" action="{{ route('courses.destroy',$course) }}" onsubmit="return confirm('Delete course?')">@csrf @method('DELETE')<button class="text-red-600">Delete</button></form></td></tr>@endforeach</tbody></table>{{ $courses->links() }}</div>
@endsection
