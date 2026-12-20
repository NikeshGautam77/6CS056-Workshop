@extends('layouts.app')

@section('title', 'Students')

@section('content')
<div class="actions">
    <h1>Students</h1>
    <a class="button" href="{{ route('students.create') }}">Add record</a>
</div>

<div class="form-group">
    <label for="student-search">Search Students</label>

    <input
        type="search"
        id="student-search"
        placeholder="Search students..."
    >
</div>

<table>
    <thead>
        <tr>
            <th>ID</th>
            <th>Name</th>
            <th>Email</th>
            <th>Phone</th>
            <th>Actions</th>
        </tr>
    </thead>
    <tbody id="student-table-body">
        {{-- Students will be loaded using Fetch API --}}
    </tbody>
</table>

<div id="student-pagination">

    <button
        type="button"
        id="student-previous"
        disabled
    >
        Previous
    </button>

    <span id="student-page">
        Page 1
    </span>

    <button
        type="button"
        id="student-next"
    >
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
                <tr>
                    <td colspan="5">Unable to load students. Please try again.</td>
                </tr>
            `;
        }
    }

    function renderStudents(data) {

        let studentTableRows = '';

        if (data.students.length === 0) {
            studentTableRows = `
            <tr>
                <td colspan="5">No students found.</td>
            </tr>
        `;

            return studentTableRows;
        }

        data.students.forEach(student => {

            studentTableRows += `
            <tr>
                <td>${student.id}</td>
                <td>${student.name}</td>
                <td>${student.email}</td>
                <td>${student.phone}</td>
                <td>
                    <a href="/students/${student.id}">View</a>
                    <a href="/students/${student.id}/edit">Edit</a>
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
