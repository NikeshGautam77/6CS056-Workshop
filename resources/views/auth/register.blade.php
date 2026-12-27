@extends('layouts.app')

@section('title', 'Register')

@section('content')
<div class="flex min-h-[60vh] items-center justify-center">
    <div class="w-full max-w-md rounded-lg border border-gray-200 bg-white p-4 shadow-sm sm:p-6">
<h1 class="mb-5 text-2xl font-bold text-gray-900">Create an Account</h1>

    <form action="/register" method="POST" class="space-y-4">

        @csrf

        <div>
            <label class="mb-1 block text-sm font-medium text-gray-700">Name:</label>
            <input type="text" name="name" value="{{ old('name') }}" class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500">

            @error('name')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="mb-1 block text-sm font-medium text-gray-700">Email:</label>
            <input type="email" name="email" value="{{ old('email') }}" class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500">

            @error('email')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="mb-1 block text-sm font-medium text-gray-700">Password:</label>
            <input type="password" name="password" class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500">

            @error('password')
                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="mb-1 block text-sm font-medium text-gray-700">Confirm Password:</label>
            <input type="password" name="password_confirmation" class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>

        <button type="submit" class="inline-flex cursor-pointer items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">Register</button>

    </form>

    <p>Already have an account?
        <a href="/login" class="font-medium text-blue-700 hover:underline">Login here</a>
    </p>
    </div>
</div>
@endsection
