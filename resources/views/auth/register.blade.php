@extends('layouts.app')
@section('title','Register')
@section('content')
<div class="mx-auto max-w-md surface rounded-2xl border border-slate-200 bg-white p-8 shadow-sm">
<h1 class="text-2xl font-black">Create account</h1>
<form method="POST" action="{{ route('register') }}" class="mt-6 space-y-4">@csrf
<label class="block text-sm font-semibold">Full name<input name="name" value="{{ old('name') }}" required class="mt-1 w-full rounded-lg border p-3"></label>
<label class="block text-sm font-semibold">Email<input name="email" type="email" value="{{ old('email') }}" required class="mt-1 w-full rounded-lg border p-3"></label>
<label class="block text-sm font-semibold">Password<input name="password" type="password" required class="mt-1 w-full rounded-lg border p-3"></label>
<label class="block text-sm font-semibold">Confirm password<input name="password_confirmation" type="password" required class="mt-1 w-full rounded-lg border p-3"></label>
<button class="w-full rounded-lg bg-indigo-600 p-3 font-bold text-white">Register</button>
</form>
<p class="mt-5 text-xs text-slate-500">New registrations receive standard-user access. An administrator must promote staff accounts.</p>
</div>
@endsection
