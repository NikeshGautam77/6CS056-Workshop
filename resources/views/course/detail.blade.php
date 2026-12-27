@extends('layouts.app')

@section('title', $course->name)

@section('content')
<h1 class="mb-5 text-2xl font-bold text-gray-900">{{ $course->name }}</h1>
    <div class="mb-6 rounded-lg border border-gray-200 bg-white p-4 shadow-sm sm:p-6">
        <div class="grid grid-cols-1 gap-4 md:grid-cols-2">

<p class="rounded-md bg-gray-50 p-3 text-gray-900"><strong class="mb-1 block text-sm font-medium text-gray-500">Description:</strong> {{ $course->description ?: 'Not provided' }}</p>
<p class="rounded-md bg-gray-50 p-3 text-gray-900"><strong class="mb-1 block text-sm font-medium text-gray-500">Duration:</strong> {{ $course->duration }} weeks</p>
<p class="rounded-md bg-gray-50 p-3 text-gray-900"><strong class="mb-1 block text-sm font-medium text-gray-500">Fee:</strong> {{ number_format((float) $course->fee, 2) }}</p>
<p class="rounded-md bg-gray-50 p-3 text-gray-900"><strong class="mb-1 block text-sm font-medium text-gray-500">Difficulty:</strong> {{ $course->difficulty }}</p>
<p class="rounded-md bg-gray-50 p-3 text-gray-900"><strong class="mb-1 block text-sm font-medium text-gray-500">Active:</strong> {{ $course->is_active ? 'Yes' : 'No' }}</p>

        </div>
    </div>
    <div class="flex flex-wrap gap-3">
        <a class="inline-flex cursor-pointer items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700" href="{{ route('courses.edit', $course) }}">Edit</a>
<a href="{{ route('courses.index') }}" class="inline-flex items-center justify-center rounded-md border border-gray-300 bg-white px-3 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-100">Back to Courses</a>
    </div>
@endsection