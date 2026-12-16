<x-layouts.app title="Students">

    <div class="flex flex-col gap-4 mb-6
                md:flex-row md:items-center md:justify-between">

        <div>
            <h1 class="text-2xl font-bold">Students</h1>

            <p class="text-gray-500 text-sm">
                Manage your student records.
            </p>
        </div>

        <a href="{{ route('students.create') }}"
           class="bg-blue-600 text-white px-4 py-2 rounded-md
                  hover:bg-blue-700">
            Create Student
        </a>

    </div>

    <!-- Search Input -->
    <div class="form-group">

        <label for="student-search">
            <br>
            <br>
            <b>Search Students</b>
            <br>
        </label>

        <input
            type="search"
            id="student-search"
            class="w-full md:max-w-sm border border-gray-300
                   bg-white px-3 py-2 rounded-md
                   focus:border-blue-500 focus:ring-2
                   focus:ring-blue-200 focus:outline-none"
            placeholder="Search students..."
        >

    </div>

    <!-- Student Table -->
    <div class="overflow-x-auto bg-white border
                border-gray-200 rounded-lg shadow-sm">
        <table class="w-full min-w-[600px] text-sm text-left
                      [&_th]:px-4 [&_th]:py-3
                      [&_td]:px-4 [&_td]:py-3
                      [&_tbody_tr]:border-b
                      [&_tbody_tr]:border-gray-200
                      [&_tbody_tr:hover]:bg-gray-50
                      [&_td:last-child]:whitespace-nowrap
                      [&_td_a]:text-blue-600
                      [&_td_a:hover]:underline">
            <thead class="bg-gray-100 text-gray-700 font-semibold">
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
    </div>

    <!-- Pagination -->
    <div id="student-pagination"
         class="flex flex-wrap items-center justify-center gap-4 mt-6">

        <button
            type="button"
            id="student-previous"
            class="bg-blue-600 text-white px-4 py-2 rounded-md
                   hover:bg-blue-700 cursor-pointer
                   disabled:opacity-50 disabled:cursor-not-allowed"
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
            class="bg-blue-600 text-white px-4 py-2 rounded-md
                   hover:bg-blue-700 cursor-pointer
                   disabled:opacity-50 disabled:cursor-not-allowed"
            disabled
        >
            Next
        </button>

    </div>




    <!-- Implementing student JS -->
     <script>

    let currentStudentPage = 1;

    let lastStudentPage = 1; //	Stores the last available page

    let studentController = null;

    let studentSearchTimeout; //Stores the debouncing timer


    const studentSearch = document.querySelector(
        '#student-search'
    );

    const studentTableBody = document.querySelector(
        '#student-table-body'
    );

    const previousButton = document.querySelector(
        '#student-previous'
    );

    const nextButton = document.querySelector(
        '#student-next'
    );

    const pageLabel = document.querySelector(
        '#student-page'
    );


    function escapeHtml(value) { //

        const element = document.createElement('div');

        element.textContent = value ?? '';

        return element.innerHTML;

    }


    async function loadStudents(page = 1) { //

        if (studentController) {
            studentController.abort();
        }

        studentController = new AbortController();

        const controller = studentController;

        const search = studentSearch.value;

        const params = new URLSearchParams({
            search: search,
            page: page
        });

        const url = "{{ route('students.data') }}" + '?' + params.toString();

        previousButton.disabled = true;

        nextButton.disabled = true;


        try {

            const response = await fetch(url, {
                signal: controller.signal,
                headers: {
                    'Accept': 'application/json'
                }
            });

            if (!response.ok) {
                throw new Error('Failed to load students');
            }

            const data = await response.json();

            if (controller.signal.aborted) {
                return;
            }

            studentTableBody.innerHTML = renderStudents(data);

            currentStudentPage = data.current_page;

            lastStudentPage = data.last_page;

            updateStudentPagination(
                currentStudentPage,
                lastStudentPage
            );

        } catch (error) {

            if (error.name === 'AbortError') {
                return;
            }

            console.error(error);

            studentTableBody.innerHTML = `
                <tr>
                    <td colspan="5">
                        Failed to load students.
                    </td>
                </tr>
            `;

            previousButton.disabled = true;

            nextButton.disabled = true;

            pageLabel.textContent = 'Unable to load page';

        }

    }


    function renderStudents(data) {

        let studentTableRows = '';

        if (data.students.length === 0) {

            return `
                <tr>
                    <td colspan="5">
                        No students found.
                    </td>
                </tr>
            `;

        }


        data.students.forEach(student => {

            studentTableRows += `

                <tr>

                    <td>${student.id}</td>

                    <td>${escapeHtml(student.name)}</td>

                    <td>${escapeHtml(student.email)}</td>

                    <td>${escapeHtml(student.phone)}</td>

                    <td>

                        <a href="/students/${student.id}">
                            View
                        </a>

                        <a href="/students/${student.id}/edit">
                            Edit
                        </a>

                    </td>

                </tr>

            `;

        });

        return studentTableRows;

    }


    function updateStudentPagination(
        currentStudentPage,
        lastStudentPage
    ) {

        previousButton.disabled = currentStudentPage === 1;

        nextButton.disabled = currentStudentPage >= lastStudentPage;

        pageLabel.textContent =
            `Page ${currentStudentPage} of ${lastStudentPage}`;

    }


    document.addEventListener('DOMContentLoaded', function () { //an event that occurs after the browser finishes parsing the HTML document.

        loadStudents(1); //automatically loads the first page, without user manually clicking search

    });


    nextButton.addEventListener('click', function () {

        if (currentStudentPage < lastStudentPage) {

            loadStudents(currentStudentPage + 1);

        }

    });


    previousButton.addEventListener('click', function () {

        if (currentStudentPage > 1) {

            loadStudents(currentStudentPage - 1);

        }

    });


    studentSearch.addEventListener('input', function () {

        clearTimeout(studentSearchTimeout);

        if (studentController) {
            studentController.abort();
        }

        previousButton.disabled = true;

        nextButton.disabled = true;

        studentSearchTimeout = setTimeout(() => {

            loadStudents(1);

        }, 300);

    });

</script>

</x-layouts.app>