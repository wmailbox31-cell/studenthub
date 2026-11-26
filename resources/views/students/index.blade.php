@extends('layouts.app')
@section('title','Students')
@section('content')
<div class="flex flex-wrap items-center justify-between gap-3"><div><h1 class="text-3xl font-black">Students</h1><p class="text-slate-500">Search and browse student records.</p></div>@if(auth()->user()->isAdmin())<a href="{{ route('students.create') }}" class="rounded-lg bg-indigo-600 px-4 py-2 font-semibold text-white">+ Add student</a>@endif</div>
<form method="GET" class="surface mt-6 grid gap-3 rounded-2xl border border-slate-200 bg-white p-4 md:grid-cols-4">
<input name="q" value="{{ request('q') }}" placeholder="Search name, email, reg. no..." class="rounded-lg border p-3 md:col-span-2">
<select name="course_id" class="rounded-lg border p-3"><option value="">All courses</option>@foreach($courses as $course)<option value="{{ $course->id }}" @selected(request('course_id')==$course->id)>{{ $course->code }} — {{ $course->name }}</option>@endforeach</select>
<select name="status" class="rounded-lg border p-3"><option value="">All statuses</option>@foreach(['active','deferred','graduated'] as $status)<option @selected(request('status')===$status)>{{ ucfirst($status) }}</option>@endforeach</select>
<div class="flex gap-2 md:col-span-4"><button class="rounded-lg bg-slate-900 px-5 py-2 font-semibold text-white dark:bg-indigo-600">Search</button><a href="{{ route('students.index') }}" class="rounded-lg border px-5 py-2">Reset</a></div>
</form>
<div class="surface mt-6 overflow-x-auto rounded-2xl border border-slate-200 bg-white shadow-sm">
<table class="w-full text-left text-sm"><thead class="bg-slate-100 text-xs uppercase text-slate-500 dark:bg-slate-800"><tr><th class="p-4">Student</th><th class="p-4">Registration no.</th><th class="p-4">Course</th><th class="p-4">Status</th><th class="p-4">Action</th></tr></thead><tbody>
@forelse($students as $student)<tr class="border-t border-slate-100 dark:border-slate-800"><td class="p-4"><div class="font-bold">{{ $student->full_name }}</div><div class="text-slate-500">{{ $student->email }}</div></td><td class="p-4">{{ $student->registration_number }}</td><td class="p-4">{{ $student->course?->code }}</td><td class="p-4"><span class="rounded-full bg-emerald-100 px-3 py-1 text-emerald-800">{{ ucfirst($student->status) }}</span></td><td class="p-4"><a class="font-semibold text-indigo-600" href="{{ route('students.show',$student) }}">View</a> @if(auth()->user()->isAdmin()) · <a class="text-indigo-600" href="{{ route('students.edit',$student) }}">Edit</a>@endif</td></tr>
@empty<tr><td colspan="5" class="p-8 text-center text-slate-500">No matching students found.</td></tr>@endforelse
</tbody></table></div>
<div class="mt-5">{{ $students->links() }}</div>
@endsection
