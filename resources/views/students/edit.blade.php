@extends('layouts.app')
@section('title','Edit student')
@section('content')
<div class="mx-auto max-w-3xl surface rounded-2xl border border-slate-200 bg-white p-7"><h1 class="text-2xl font-black">Edit student</h1>
<form method="POST" action="{{ route('students.update',$student) }}" enctype="multipart/form-data" class="mt-6 space-y-5">@csrf @method('PUT') @include('students._form')<button class="rounded-lg bg-indigo-600 px-5 py-3 font-bold text-white">Update student</button></form></div>
@endsection
