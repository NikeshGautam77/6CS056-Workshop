@extends('layouts.app')

@section('title', 'Courses')

@section('content')
<div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
    <div>
        <h1 class="text-2xl font-bold text-gray-900">Courses</h1>
        <p class="mt-1 text-sm text-gray-600">View and manage courses.</p>
    </div>
    <a class="inline-flex cursor-pointer items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700" href="{{ route('courses.create') }}">Add Course</a>
</div>

<div class="mb-4">
    <label for="course-search" class="mb-1 block text-sm font-medium text-gray-700">Search Courses</label>

    <input
        type="search"
        id="course-search"
        placeholder="Search by course name..."
     class="block w-full max-w-md rounded-md border border-gray-300 bg-white px-3 py-2 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500">
</div>

<div class="overflow-x-auto rounded-lg border border-gray-200 bg-white shadow-sm">
<table class="w-full min-w-[600px] text-left text-sm">
    <thead class="bg-gray-100 text-gray-700">
        <tr class="border-b border-gray-200 hover:bg-gray-50">
            <th class="whitespace-nowrap px-4 py-3 font-semibold">ID</th>
            <th class="whitespace-nowrap px-4 py-3 font-semibold">Name</th>
            <th class="whitespace-nowrap px-4 py-3 font-semibold">Duration (weeks)</th>
            <th class="whitespace-nowrap px-4 py-3 font-semibold">Fee</th>
            <th class="whitespace-nowrap px-4 py-3 font-semibold">Difficulty</th>
            <th class="whitespace-nowrap px-4 py-3 font-semibold">Active</th>
            <th class="whitespace-nowrap px-4 py-3 font-semibold">Actions</th>
        </tr>
    </thead>
    <tbody id="course-results">
        @forelse ($courses as $course)
            <tr class="border-b border-gray-200 hover:bg-gray-50">
                <td class="px-4 py-3 text-gray-700">{{ $course->id }}</td>
                <td class="px-4 py-3 text-gray-700">{{ $course->name }}</td>
                <td class="px-4 py-3 text-gray-700">{{ $course->duration }}</td>
                <td class="px-4 py-3 text-gray-700">Rs. {{ number_format((float) $course->fee, 2) }}</td>
                <td class="px-4 py-3 text-gray-700">{{ $course->difficulty }}</td>
                <td class="px-4 py-3 text-gray-700">{{ $course->is_active ? 'Yes' : 'No' }}</td>
                <td class="actions px-4 py-3 text-gray-700">
                    <a href="{{ route('courses.show', $course) }}" class="mr-2 inline-flex rounded-md px-2 py-1 font-medium text-blue-700 hover:bg-blue-50">View</a>
                    <a href="{{ route('courses.edit', $course) }}" class="mr-2 inline-flex rounded-md px-2 py-1 font-medium text-blue-700 hover:bg-blue-50">Edit</a>
                    <form method="POST" action="{{ route('courses.destroy', $course) }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="cursor-pointer rounded-md bg-red-600 px-3 py-2 text-sm font-semibold text-white hover:bg-red-700">Delete</button>
                    </form>
                </td>
            </tr>
        @empty
            <tr class="border-b border-gray-200 hover:bg-gray-50">
                <td colspan="7" class="px-4 py-3 text-gray-700">No courses found.</td>
            </tr>
        @endforelse
    </tbody>
</table>
</div>

<script>
    const searchInput = document.querySelector('#course-search');
    const courseResults = document.querySelector('#course-results');

    let searchTimeout;
    let courseController = null;

    async function searchCourses(search) {
        // Cancel the previous request before starting a new one.
        if (courseController) {
            courseController.abort();
        }

        courseController = new AbortController();

        try {
            const params = new URLSearchParams({ search });

            const response = await fetch(`/courses/search?${params.toString()}`, {
                signal: courseController.signal,
            });

            if (!response.ok) {
                throw new Error(`Search request failed with status ${response.status}`);
            }

            const courses = await response.json();

            if (courses.length === 0) {
                courseResults.innerHTML = `
                    <tr class="border-b border-gray-200 hover:bg-gray-50">
                        <td colspan="7" class="px-4 py-3 text-gray-700">No courses found.</td>
                    </tr>
                `;

                return;
            }

            courseResults.innerHTML = courses.map(buildTableRow).join('');
        } catch (error) {
            if (error.name === 'AbortError') {
                return;
            }

            courseResults.innerHTML = `
                <tr class="border-b border-gray-200 hover:bg-gray-50">
                    <td colspan="7" class="px-4 py-3 text-gray-700">Unable to load courses. Please try again.</td>
                </tr>
            `;
        }
    }

    searchInput.addEventListener('input', function () {
        // Debounce: wait until the user stops typing before searching.
        clearTimeout(searchTimeout);

        searchTimeout = setTimeout(() => {
            searchCourses(this.value);
        }, 300);
    });

    function buildTableRow(course) {

        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

        return `
        <tr class="border-b border-gray-200 hover:bg-gray-50">
            <td class="px-4 py-3 text-gray-700">${course.id}</td>
            <td class="px-4 py-3 text-gray-700">${course.name}</td>
            <td class="px-4 py-3 text-gray-700">${course.duration}</td>
            <td class="px-4 py-3 text-gray-700">Rs. ${Number(course.fee).toLocaleString('en-US', { minimumFractionDigits: 2, maximumFractionDigits: 2 })}</td>
            <td class="px-4 py-3 text-gray-700">${course.difficulty}</td>
            <td class="px-4 py-3 text-gray-700">${course.is_active ? 'Yes' : 'No'}</td>
            <td class="px-4 py-3 text-gray-700">
                <a href="/courses/${course.id}" class="mr-2 inline-flex rounded-md px-2 py-1 font-medium text-blue-700 hover:bg-blue-50">View</a>
                <a href="/courses/${course.id}/edit" class="mr-2 inline-flex rounded-md px-2 py-1 font-medium text-blue-700 hover:bg-blue-50">Edit</a>

                <form action="/courses/${course.id}" method="POST" class="inline-form" onsubmit="return confirm('Are you sure you want to delete this record?')">

                    <input type="hidden" name="_token" value="${csrfToken}" autocomplete="off" class="block w-full max-w-md rounded-md border border-gray-300 bg-white px-3 py-2 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500">

                    <input type="hidden" name="_method" value="DELETE" class="block w-full max-w-md rounded-md border border-gray-300 bg-white px-3 py-2 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    <button type="submit" class="cursor-pointer rounded-md bg-red-600 px-3 py-2 text-sm font-semibold text-white hover:bg-red-700">Delete</button>
                </form>
            </td>
        </tr>
    `

    }
</script>
@endsection