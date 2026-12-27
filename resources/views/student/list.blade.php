@extends('layouts.app')

@section('title', 'Students')

@section('content')
<div class="mb-6 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
    <div>
        <h1 class="text-2xl font-bold text-gray-900">Students</h1>
        <p class="mt-1 text-sm text-gray-600">View and manage student records.</p>
    </div>
    <a class="inline-flex cursor-pointer items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700" href="{{ route('students.create') }}">Add Student</a>
</div>

<div class="mb-4">
    <label for="student-search" class="mb-1 block text-sm font-medium text-gray-700">Search Students</label>

    <input
        type="search"
        id="student-search"
        placeholder="Search students..."
     class="block w-full max-w-md rounded-md border border-gray-300 bg-white px-3 py-2 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500">
</div>

<div class="overflow-x-auto rounded-lg border border-gray-200 bg-white shadow-sm">
<table class="w-full min-w-[600px] text-left text-sm">
    <thead class="bg-gray-100 text-gray-700">
        <tr class="border-b border-gray-200 hover:bg-gray-50">
            <th class="whitespace-nowrap px-4 py-3 font-semibold">ID</th>
            <th class="whitespace-nowrap px-4 py-3 font-semibold">Name</th>
            <th class="whitespace-nowrap px-4 py-3 font-semibold">Email</th>
            <th class="whitespace-nowrap px-4 py-3 font-semibold">Phone</th>
            <th class="whitespace-nowrap px-4 py-3 font-semibold">Actions</th>
        </tr>
    </thead>
    <tbody id="student-table-body">
        {{-- Students will be loaded using Fetch API --}}
    </tbody>
</table>
</div>

<div id="student-pagination" class="mt-4 flex flex-wrap items-center gap-3 text-sm text-gray-700">

    <button
        type="button"
        id="student-previous"
        disabled
     class="cursor-pointer rounded-md border border-gray-300 bg-white px-3 py-2 text-sm font-medium text-gray-700 hover:bg-gray-100 disabled:cursor-not-allowed disabled:opacity-50">
        Previous
    </button>

    <span id="student-page">
        Page 1
    </span>

    <button
        type="button"
        id="student-next"
     class="cursor-pointer rounded-md border border-gray-300 bg-white px-3 py-2 text-sm font-medium text-gray-700 hover:bg-gray-100 disabled:cursor-not-allowed disabled:opacity-50">
        Next
    </button>

</div>

<script>
    let currentStudentPage = 1;
    let lastStudentPage = 1;
    let studentController = null;
    let studentSearchTimeout;

    async function loadStudents(page = 1) {

        // Get the current search value.
        const search = document.querySelector('#student-search').value;

        // Build the URL containing the search term and the page.
        const params = new URLSearchParams({ search, page });
        const url = `/students/data?${params.toString()}`;

        // Abort the previous request, then create a new controller.
        if (studentController) {
            studentController.abort();
        }

        studentController = new AbortController();

        try {
            const response = await fetch(url, {
                signal: studentController.signal,
            });

            // Check whether the response was successful.
            if (!response.ok) {
                throw new Error(`Failed to load students: ${response.status}`);
            }

            // Convert the response to JSON.
            const data = await response.json();

            // Render the students.
            document.querySelector('#student-table-body').innerHTML = renderStudents(data);

            // Update the pagination state and controls.
            currentStudentPage = data.current_page;
            lastStudentPage = data.last_page;

            updateStudentPagination(currentStudentPage, lastStudentPage);
        } catch (error) {
            if (error.name === 'AbortError') {
                return;
            }

            // Handle a genuine request error.
            document.querySelector('#student-table-body').innerHTML = `
                <tr class="border-b border-gray-200 hover:bg-gray-50">
                    <td colspan="5" class="px-4 py-3 text-gray-700">Unable to load students. Please try again.</td>
                </tr>
            `;
        }
    }

    function renderStudents(data) {

        let studentTableRows = '';

        if (data.students.length === 0) {
            studentTableRows = `
            <tr class="border-b border-gray-200 hover:bg-gray-50">
                <td colspan="5" class="px-4 py-3 text-gray-700">No students found.</td>
            </tr>
        `;

            return studentTableRows;
        }

        data.students.forEach(student => {

            studentTableRows += `
            <tr class="border-b border-gray-200 hover:bg-gray-50">
                <td class="px-4 py-3 text-gray-700">${student.id}</td>
                <td class="px-4 py-3 text-gray-700">${student.name}</td>
                <td class="px-4 py-3 text-gray-700">${student.email}</td>
                <td class="px-4 py-3 text-gray-700">${student.phone}</td>
                <td class="px-4 py-3 text-gray-700">
                    <a href="/students/${student.id}" class="mr-2 inline-flex rounded-md px-2 py-1 font-medium text-blue-700 hover:bg-blue-50">View</a>
                    <a href="/students/${student.id}/edit" class="mr-2 inline-flex rounded-md px-2 py-1 font-medium text-blue-700 hover:bg-blue-50">Edit</a>
                </td>
            </tr>
        `;
        });

        return studentTableRows;
    }

    function updateStudentPagination(currentStudentPage, lastStudentPage) {
        const previousButton =
            document.querySelector("#student-previous");

        const nextButton =
            document.querySelector("#student-next");

        const pageLabel =
            document.querySelector("#student-page");

        // Disable Previous on the first page.
        previousButton.disabled = currentStudentPage === 1;

        // Disable Next on the last page.
        nextButton.disabled = currentStudentPage === lastStudentPage;

        // Display the current page.
        pageLabel.textContent = `Page ${currentStudentPage}`;

    }

    document.addEventListener("DOMContentLoaded", function () {

        // Load the first page of students.
        loadStudents(1);
    });

    document
        .querySelector("#student-next")
        .addEventListener("click", function () {

            // Do not go past the last page.
            if (currentStudentPage >= lastStudentPage) {
                return;
            }

            loadStudents(currentStudentPage + 1);
        });

    document
        .querySelector("#student-previous")
        .addEventListener("click", function () {

            // Do not go before the first page.
            if (currentStudentPage <= 1) {
                return;
            }

            loadStudents(currentStudentPage - 1);
        });

    document
        .querySelector("#student-search")
        .addEventListener("input", function () {

            // Cancel the previous timeout.
            clearTimeout(studentSearchTimeout);

            // Start a new timeout; searching always starts from page 1.
            studentSearchTimeout = setTimeout(function () {
                loadStudents(1);
            }, 300);
        });
</script>
@endsection