@extends('layouts.app')
@section('title','Login')
@section('content')
<div class="mx-auto max-w-md surface rounded-2xl border border-slate-200 bg-white p-8 shadow-sm">
<h1 class="text-2xl font-black">Sign in</h1>
<form method="POST" action="{{ route('login') }}" class="mt-6 space-y-4">@csrf
<label class="block text-sm font-semibold">Email<input name="email" type="email" value="{{ old('email') }}" required autofocus class="mt-1 w-full rounded-lg border p-3"></label>
<label class="block text-sm font-semibold">Password<input name="password" type="password" required class="mt-1 w-full rounded-lg border p-3"></label>
<label class="flex items-center gap-2 text-sm"><input type="checkbox" name="remember" value="1"> Remember me</label>
<button class="w-full rounded-lg bg-indigo-600 p-3 font-bold text-white">Login</button>
</form><p class="mt-5 text-sm text-slate-500">No account? <a class="text-indigo-600" href="{{ route('register') }}">Register</a></p>
</div>
@endsection
