@extends('layouts.app')

@section('title', 'Create Student')

@section('content')
<div class="mx-auto w-full max-w-2xl rounded-lg border border-gray-200 bg-white p-4 shadow-sm sm:p-6">
    <h1 class="mb-4 text-2xl font-bold text-gray-900">Create Student</h1>

    @include('partials.errors')

    <form method="POST" action="{{ route('students.store') }}">
        @csrf

        <x-form-input name="name" label="Name" type="text" />
        <x-form-input name="email" label="Email" type="email" />
        <x-form-input name="phone" label="Phone" type="text" />
        <x-form-textarea name="address" label="Address" />
        <x-form-input name="date_of_birth" label="Date of Birth" type="date" />

        <div class="mt-6 flex flex-wrap gap-3">
            <button type="submit" class="inline-flex cursor-pointer items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">Create Student</button>
            <a href="{{ route('students.index') }}" class="inline-flex items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-100">Back to Students</a>
        </div>
    </form>
</div>
@endsection
