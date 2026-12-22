@extends('layouts.guest')

@section('title', 'Login')

@section('content')
<div class="bg-white rounded-2xl shadow-lg p-6 md:p-8">
    <form method="POST" action="{{ route('login.attempt') }}">
        @csrf

        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
            <input type="email" name="email" required autofocus
                   value="{{ old('email') }}"
                   placeholder="nama@email.com"
                   class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-400">
        </div>

        <div class="mb-4">
            <label class="block text-sm font-medium text-gray-700 mb-1">Password</label>
            <input type="password" name="password" required
                   placeholder="••••••••"
                   class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-indigo-400">
        </div>

        <div class="mb-4 flex items-center gap-2">
            <input type="checkbox" name="remember" id="remember" value="1"
                   {{ old('remember') ? 'checked' : '' }}
                   class="rounded border-gray-300">
            <label for="remember" class="text-sm text-gray-600">Ingat saya</label>
        </div>

        <button type="submit"
                class="w-full bg-indigo-600 text-white py-2.5 rounded-lg font-semibold hover:bg-indigo-700 transition">
            Masuk
        </button>
    </form>
</div>

<div class="text-center text-xs text-gray-500 mt-4">
    Belum punya akun? Hubungi administrator.
</div>
@endsection