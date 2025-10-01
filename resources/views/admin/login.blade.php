@extends('layouts.app')

@section('title', 'Login Admin - Perpustakaan Digital')

@section('content')
<div class="flex items-center justify-center">
    <div class="bg-white rounded-lg shadow-lg p-8 w-full max-w-md">
        <h2 class="text-2xl font-bold text-center text-purple-700 mb-6">Login Admin</h2>
        
        <form method="POST" action="{{ route('admin.login.submit') }}">
            @csrf
            <div class="mb-4">
                <label class="block text-gray-700 mb-2">Username</label>
                <input type="text" name="username" class="w-full border border-gray-300 rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-purple-400" required>
            </div>
            <div class="mb-6">
                <label class="block text-gray-700 mb-2">Password</label>
                <input type="password" name="password" class="w-full border border-gray-300 rounded px-4 py-2 focus:outline-none focus:ring-2 focus:ring-purple-400" required>
            </div>
            <button type="submit" class="w-full bg-purple-600 text-white py-2 rounded hover:bg-purple-700 transition font-semibold">Login</button>
        </form>
        <div class="mt-4 text-center">
            <a href="{{ url('/') }}" class="text-purple-600 hover:underline">Kembali ke Beranda</a>
        </div>
    </div>
</div>
@endsection
