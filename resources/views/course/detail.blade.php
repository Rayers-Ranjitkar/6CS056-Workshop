<x-layouts.app title="Course Details">

    <div class="bg-white border border-gray-200
                rounded-lg shadow-sm p-4 md:p-8">

        <h1 class="text-2xl font-bold mb-6">
            Course Details
        </h1>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <p>
                <strong class="block text-sm text-gray-500">
                    ID
                </strong>

                <span class="font-semibold text-gray-900">
                    {{ $course->id }}
                </span>
            </p>

            <p>
                <strong class="block text-sm text-gray-500">
                    Name
                </strong>

                <span class="font-semibold text-gray-900">
                    {{ $course->name }}
                </span>
            </p>

            <p>
                <strong class="block text-sm text-gray-500">
                    Description
                </strong>

                <span class="font-semibold text-gray-900">
                    {{ $course->description }}
                </span>
            </p>

            <p>
                <strong class="block text-sm text-gray-500">
                    Duration
                </strong>

                <span class="font-semibold text-gray-900">
                    {{ $course->duration }} weeks
                </span>
            </p>

            <p>
                <strong class="block text-sm text-gray-500">
                    Fee
                </strong>

                <span class="font-semibold text-gray-900">
                    {{ number_format($course->fee, 2) }}
                </span>
            </p>

            <p>
                <strong class="block text-sm text-gray-500">
                    Difficulty
                </strong>

                <span class="font-semibold text-gray-900">
                    {{ $course->difficulty }}
                </span>
            </p>

            <p>
                <strong class="block text-sm text-gray-500">
                    Active
                </strong>

                <span class="font-semibold text-gray-900">
                    {{ $course->is_active ? 'Yes' : 'No' }}
                </span>
            </p>
        </div>

        <div class="flex flex-wrap gap-3 mt-6">
            <a href="{{ route('courses.edit', $course) }}"
               class="inline-block bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 cursor-pointer">
                Edit Course
            </a>

            <a href="{{ route('courses.index') }}"
               class="inline-block bg-gray-200 text-gray-700 px-4 py-2 rounded-md hover:bg-gray-300 cursor-pointer">
                Back to Courses
            </a>
        </div>

    </div>

</x-layouts.app>