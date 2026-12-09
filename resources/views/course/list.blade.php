<x-layouts.app title="Courses">

    <h1>Courses</h1>

    <a href="{{ route('courses.create') }}"
       class="btn">
        Create Course
    </a>

    <div class="form-group">
        <label for="course-search">            
            <br>
            <br>
            <b>Search Students</b>
            <br>
        </label></label>

        <input
            type="search"
            id="course-search"
            placeholder="Search by course name..."
        >
    </div>

    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Duration</th>
                <th>Fee</th>
                <th>Difficulty</th>
                <th>Active</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody id="course-results">
            @forelse($courses as $course)
                <tr>
                    <td>{{ $course->id }}</td>
                    <td>{{ $course->name }}</td>
                    <td>{{ $course->duration }} weeks</td>
                    <td>{{ number_format($course->fee, 2) }}</td>
                    <td>{{ $course->difficulty }}</td>

                    <td>
                        {{ $course->is_active ? 'Yes' : 'No' }}
                    </td>

                    <td>
                        <a href="{{ route('courses.show', $course) }}">
                            View
                        </a>

                        <a href="{{ route('courses.edit', $course) }}">
                            Edit
                        </a>

                        <x-delete-form
                            :action="route('courses.destroy', $course)"
                        />
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">
                        No courses found.
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>


    <!-- Fetch API, debouncing, AbortController, table rendering and error handling -->

    <script>
    const searchInput = document.querySelector('#course-search');

    const courseResults = document.querySelector('#course-results');

    let searchTimeout; //Debouncing aka latency , laravel = without debounce no of req = 7, with 300ms debouncing no of request = 1

    let courseController = null;


    function escapeHtml(value) {

        const element = document.createElement('div');

        element.textContent = value ?? '';

        return element.innerHTML;

    }


    async function searchCourses(search) {

        if (courseController) {
            courseController.abort();
        }

        courseController = new AbortController(); //This creates a new controller for the next request.

        const controller = courseController;

        const params = new URLSearchParams({
            search: search
        });

        const url = "{{ route('courses.search') }}" + '?' + params.toString(); //.toString() makes search=Laravel+Basics if search = laravel Basics (auto formatting)

        try {

            const response = await fetch(url, { //With Fetch, JavaScript can request data from Laravel without refreshing the entire page. //Previously, whenever we wanted data from Laravel, we visited a route and Laravel returned an entire Blade page. 
                signal: controller.signal, //This connects the Fetch request to its AbortController. Cancels an existing Fetch operation //Older result doesn't overwrite the newer search keyword when typing and only latest result aka typed in search is displayed
                headers: {
                    'Accept': 'application/json'
                }
            });

            if (!response.ok) { //hecks whether the HTTP response was successful (status 200–299).
                throw new Error('Failed to load courses');
            }

            const courses = await response.json();

            if (controller.signal.aborted) {
                return;
            }

            if (courses.length === 0) {

                courseResults.innerHTML = `
                    <tr>
                        <td colspan="6">
                            No courses found.
                        </td>
                    </tr>
                `;

                return;
            }

            courseResults.innerHTML = courses
                .map(course => buildTableRow(course)) //map() converts each course object into an HTML table row.
                .join(''); //join('') combines all those rows into one HTML string. 

        } catch (error) {

            if (error.name === 'AbortError') {
                return;
            }

            console.error(error);

            courseResults.innerHTML = `
                <tr>
                    <td colspan="6">
                        Failed to load courses.
                    </td>
                </tr>
            `;

        }

    }


    //Debouncing prevents unnecessary requests while the user is still typing.
    searchInput.addEventListener('input', function () { //Debouncing aka latency , laravel = without debounce no of req = 7, with 300ms debouncing no of request = 1

        clearTimeout(searchTimeout); //clearTimeout() cancels the previously scheduled function. Every time the user types another character, the old timer is cancelled and a new timer starts.

        if (courseController) {
            courseController.abort(); //abortController = This cancels the previous Fetch operation in the browser.
        }

        searchTimeout = setTimeout(() => {

            searchCourses(this.value); //setTimeout() schedules a function to execute after 300 milliseconds.

        }, 300);

    });


    function buildTableRow(course) {

        const csrfToken = document
            .querySelector('meta[name="csrf-token"]')
            ?.getAttribute('content');

        return `

            <tr>

                <td>${course.id}</td>

                <td>${escapeHtml(course.name)}</td>

                <td>${escapeHtml(course.duration)}</td>

                <td>Rs. ${Number(course.fee).toFixed(2)}</td>

                <td>${escapeHtml(course.difficulty)}</td>

                <td>

                    <a href="/courses/${course.id}">
                        View
                    </a>

                    <a href="/courses/${course.id}/edit">
                        Edit
                    </a>

                    <form
                        action="/courses/${course.id}"
                        method="POST"
                        class="inline-form"
                        onsubmit="return confirm('Are you sure you want to delete this record?')"
                    >

                        <input
                            type="hidden"
                            name="_token"
                            value="${csrfToken}"
                        >

                        <input
                            type="hidden"
                            name="_method"
                            value="DELETE"
                        >

                        <button type="submit" class="btn">
                            Delete
                        </button>

                    </form>

                </td>

            </tr>

        `;

    }

</script>

</x-layouts.app>