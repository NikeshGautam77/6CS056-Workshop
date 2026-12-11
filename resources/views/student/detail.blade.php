@extends('layouts.app')

@section('title', $record->name)

@section('content')
    <h1>{{ $record->name }}</h1>

    @foreach($record->getAttributes() as $key => $value)
        @if($key !== 'date_of_birth')
            <p>
                <strong>{{ ucwords(str_replace('_', ' ', $key)) }}:</strong>
                {{ $value }}
            </p>
        @endif
    @endforeach

    <p>
        <strong>Date of Birth:</strong>
        {{ $record->date_of_birth?->format('d M Y') }}
    </p>

    <p>
        <strong>Age:</strong>
        {{ $record->age ?? 'Not available' }}
    </p>

    <a class="button" href="{{ route('students.edit', $record->id) }}">Edit</a>
    <a href="{{ route('students.index') }}">Back</a>
@endsection