<x-layouts.app title="Courses">

    <div class="flex flex-col gap-4 mb-6
                md:flex-row md:items-center md:justify-between">

        <div>
            <h1 class="text-2xl font-bold">Courses</h1>

            <p class="text-gray-500 text-sm">
                Manage your available courses.
            </p>
        </div>

        <a href="{{ route('courses.create') }}"
           class="bg-blue-600 text-white px-4 py-2 rounded-md
                  hover:bg-blue-700">
            Create Course
        </a>

    </div>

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
            class="w-full md:max-w-sm border border-gray-300
                   bg-white px-3 py-2 rounded-md
                   focus:border-blue-500 focus:ring-2
                   focus:ring-blue-200 focus:outline-none"
            placeholder="Search by course name..."
        >
    </div>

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
                            <div class="inline-flex items-center gap-3">
                                <a href="{{ route('courses.show', $course) }}">
                                    View
                                </a>

                                <a href="{{ route('courses.edit', $course) }}">
                                    Edit
                                </a>

                                <x-delete-form
                                    :action="route('courses.destroy', $course)"
                                />
                            </div>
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
    </div>


    <!-- Fetch API, debouncing, AbortController, table rendering and error handling -->

    <script>
    const searchInput = document.querySelector('#course-search');

    const courseResults = document.querySelector('#course-results');

    let searchTimeout; //Debouncing aka latency , laravel = without debounce no of req = 7, with 300ms debouncing no of request = 1

    let courseController = null;


    function escapeHtml(value) {

        const element = document.createElement('div');

        element.textContent = value ?? ''; //because we used textContent, the browser understands that the entire value is ordinary text, not HTML instructions.

        return element.innerHTML;

    }


    async function searchCourses(search) {

        if (courseController) {
            courseController.abort(); //Cancels the previous request
        }

        courseController = new AbortController(); //This creates a new controller for the next request. //AbortController is a built in class

        const controller = courseController;

        const params = new URLSearchParams({
            search: search
        });

        const url = "{{ route('courses.search') }}" + '?' + params.toString(); //.toString() makes search=Laravel+Basics if search = laravel Basics (auto formatting) //course.search = url name i.e. course/search route so it's the route name we defined in web.php

        try {

            const response = await fetch(url, { //With Fetch, JavaScript can request data from Laravel without refreshing the entire page. //Previously, whenever we wanted data from Laravel, we visited a route and Laravel returned an entire Blade page. 
                signal: controller.signal, //This connects our AbortController to the Fetch request. i.e. without this controller.abort(); wouldn't work  //This connects the Fetch request to its AbortController. Cancels an existing Fetch operation //Older result doesn't overwrite the newer search keyword when typing and only latest result aka typed in search is displayed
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

                    <div class="inline-flex items-center gap-3">
                        <a href="/courses/${course.id}">
                            View
                        </a>

                        <a href="/courses/${course.id}/edit">
                            Edit
                        </a>

                        <form
                            action="/courses/${course.id}"
                            method="POST"
                            class="inline-block"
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

                            <button type="submit" class="bg-red-600 text-white px-3 py-2 rounded-md hover:bg-red-700 cursor-pointer">
                                Delete
                            </button>

                        </form>
                    </div>

                </td>

            </tr>

        `;

    }

</script>

</x-layouts.app>