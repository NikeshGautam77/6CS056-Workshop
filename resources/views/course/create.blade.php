@extends('layouts.app')

@section('title', 'Create Course')

@section('content')
<h1>Create Course</h1>
@include('partials.errors')

<form method="POST" action="{{ route('courses.store') }}">
    @csrf

    <label for="name">Name</label>
    <input id="name" name="name" type="text" value="{{ old('name', $course->name ?? '') }}" required>

    <label for="description">Description</label>
    <textarea id="description" name="description">{{ old('description', $course->description ?? '') }}</textarea>

    <label for="duration">Duration (weeks)</label>
    <input id="duration" name="duration" type="number" min="1" value="{{ old('duration', $course->duration ?? '') }}" required>

    <label for="fee">Fee</label>
    <input id="fee" name="fee" type="number" min="0" step="0.01" value="{{ old('fee', $course->fee ?? '') }}" required>

    <label for="difficulty">Difficulty</label>
    <select id="difficulty" name="difficulty" required>
        @foreach (['Easy', 'Medium', 'Hard'] as $level)
            <option value="{{ $level }}" {{ old('difficulty', $course->difficulty ?? '') === $level ? 'selected' : '' }}>{{ $level }}</option>
        @endforeach
    </select>

    <input type="hidden" name="is_active" value="0">
    <label for="is_active">
        <input type="checkbox" id="is_active" name="is_active" value="1" {{ old('is_active', $course->is_active ?? true) ? 'checked' : '' }}>
        Active
    </label>

    <button type="submit">Save Course</button>
    <a href="{{ route('courses.index') }}">Cancel</a>
</form>
@endsection
