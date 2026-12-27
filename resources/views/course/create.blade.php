@extends('layouts.app')

@section('title', 'Create Course')

@section('content')
<div class="mx-auto w-full max-w-2xl rounded-lg border border-gray-200 bg-white p-4 shadow-sm sm:p-6">
    <h1 class="mb-4 text-2xl font-bold text-gray-900">Create Course</h1>

    @include('partials.errors')

    <form method="POST" action="{{ route('courses.store') }}">
        @csrf

        <x-form-input name="name" label="Name" type="text" required />
        <x-form-textarea name="description" label="Description" />
        <x-form-input name="duration" label="Duration (weeks)" type="number" min="1" required />
        <x-form-input name="fee" label="Fee" type="number" min="0" step="0.01" required />
        <x-form-select name="difficulty" label="Difficulty" :options="['Easy', 'Medium', 'Hard']" required />
        <input type="hidden" name="is_active" value="0">
        <label for="is_active" class="mb-4 flex items-center gap-2 text-sm font-medium text-gray-700">
            <input type="checkbox" id="is_active" name="is_active" value="1" class="size-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500" {{ old('is_active', true) ? 'checked' : '' }}>
            Active
        </label>

        <div class="mt-6 flex flex-wrap gap-3">
            <button type="submit" class="inline-flex cursor-pointer items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">Save Course</button>
            <a href="{{ route('courses.index') }}" class="inline-flex items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-100">Cancel</a>
        </div>
    </form>
</div>
@endsection
