@extends('layouts.app')
@section('title','Deleted students')
@section('content')
<h1 class="text-3xl font-black">Deleted students</h1>
<div class="surface mt-6 overflow-x-auto rounded-xl border bg-white p-4"><table class="w-full text-left"><thead><tr><th class="p-3">Name</th><th class="p-3">Registration</th><th class="p-3">Actions</th></tr></thead><tbody>@forelse($students as $student)<tr class="border-t"><td class="p-3">{{ $student->full_name }}</td><td class="p-3">{{ $student->registration_number }}</td><td class="p-3"><form class="inline" method="POST" action="{{ route('students.restore',$student->id) }}">@csrf @method('PATCH')<button class="text-indigo-600">Restore</button></form> <form class="inline" method="POST" action="{{ route('students.force-delete',$student->id) }}" onsubmit="return confirm('Permanently delete?')">@csrf @method('DELETE')<button class="text-red-600">Delete forever</button></form></td></tr>@empty<tr><td colspan="3" class="p-3">Trash is empty.</td></tr>@endforelse</tbody></table></div><div class="mt-4">{{ $students->links() }}</div>
@endsection
