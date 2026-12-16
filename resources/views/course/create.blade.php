<x-layouts.app title="Create Course">

    <div class="w-full max-w-2xl mx-auto bg-white
                border border-gray-200 rounded-lg
                shadow-sm p-4 md:p-8">

        <h1 class="text-2xl font-bold mb-6">
            Create Course
        </h1>

        <form action="{{ route('courses.store') }}"
              method="POST">

            @csrf

            @include('course._form')

            <div class="flex flex-wrap gap-3 mt-6">

                <button type="submit"
                        class="bg-blue-600 text-white px-4 py-2
                               rounded-md hover:bg-blue-700 cursor-pointer">

                    Create Course

                </button>

                <a href="{{ route('courses.index') }}"
                   class="bg-gray-200 text-gray-700 px-4 py-2
                          rounded-md hover:bg-gray-300">

                    Cancel

                </a>

            </div>

        </form>

    </div>

</x-layouts.app>