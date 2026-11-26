@extends('layouts.app')
@section('title','Dashboard')
@section('content')
<div class="flex flex-wrap items-center justify-between gap-3"><div><h1 class="text-3xl font-black">Dashboard</h1><p class="mt-1 text-slate-500">Overview of your department records.</p></div><a href="{{ route('students.index') }}" class="rounded-lg bg-indigo-600 px-4 py-2 font-semibold text-white">View students</a></div>
<div class="mt-7 grid gap-4 sm:grid-cols-3">
@foreach([['Students',$studentCount],['Courses',$courseCount],['Users',$userCount]] as [$label,$value])
<div class="surface rounded-2xl border border-slate-200 bg-white p-6 shadow-sm"><p class="text-sm text-slate-500">{{ $label }}</p><p class="mt-2 text-4xl font-black">{{ number_format($value) }}</p></div>
@endforeach
</div>
<div class="surface mt-8 rounded-2xl border border-slate-200 bg-white p-6"><h2 class="text-xl font-bold">Recently added students</h2><div class="mt-4 space-y-3">@forelse($recentStudents as $student)<a href="{{ route('students.show',$student) }}" class="flex justify-between border-b pb-3 text-sm"><span>{{ $student->full_name }}</span><span class="text-slate-500">{{ $student->registration_number }}</span></a>@empty<p class="text-slate-500">No students yet.</p>@endforelse</div></div>
@endsection
