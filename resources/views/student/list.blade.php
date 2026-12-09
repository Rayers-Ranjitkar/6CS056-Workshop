<x-layouts.app title="Students">

    <h1>Students</h1>

    <a href="{{ route('students.create') }}" class="btn">
        Create Student
    </a>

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
            placeholder="Search students..."
        >

    </div>

    <!-- Student Table -->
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

    <!-- Pagination -->
    <div id="student-pagination">

        <button
            type="button"
            id="student-previous"
            class="btn"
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
            class="btn"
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