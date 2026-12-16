<x-layouts.app title="Student Details">

    <div class="bg-white border border-gray-200
                rounded-lg shadow-sm p-4 md:p-8">

        <h1 class="text-2xl font-bold mb-6">
            Student Details
        </h1>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <p>
                <strong class="block text-sm text-gray-500">
                    ID
                </strong>

                <span class="font-semibold text-gray-900">
                    {{ $student->id }}
                </span>
            </p>

            <p>
                <strong class="block text-sm text-gray-500">
                    Name
                </strong>

                <span class="font-semibold text-gray-900">
                    {{ $student->name }}
                </span>
            </p>

            <p>
                <strong class="block text-sm text-gray-500">
                    Email
                </strong>

                <span class="font-semibold text-gray-900">
                    {{ $student->email }}
                </span>
            </p>

            <p>
                <strong class="block text-sm text-gray-500">
                    Phone
                </strong>

                <span class="font-semibold text-gray-900">
                    {{ $student->phone }}
                </span>
            </p>

            <p>
                <strong class="block text-sm text-gray-500">
                    Address
                </strong>

                <span class="font-semibold text-gray-900">
                    {{ $student->address }}
                </span>
            </p>

            <p>
                <strong class="block text-sm text-gray-500">
                    Date of Birth
                </strong>

                <span class="font-semibold text-gray-900">
                    {{ $student->date_of_birth?->format('d M Y') }}
                </span>
            </p>

            <p>
                <strong class="block text-sm text-gray-500">
                    Age
                </strong>

                <span class="font-semibold text-gray-900">
                    {{ $student->age ?? 'Not available' }}
                </span>
            </p>
        </div>

        <div class="flex flex-wrap gap-3 mt-6">
            <a href="{{ route('students.edit', $student) }}"
               class="inline-block bg-blue-600 text-white px-4 py-2 rounded-md hover:bg-blue-700 cursor-pointer">
                Edit Student
            </a>

            <a href="{{ route('students.index') }}"
               class="inline-block bg-gray-200 text-gray-700 px-4 py-2 rounded-md hover:bg-gray-300 cursor-pointer">
                Back to Students
            </a>
        </div>

    </div>

</x-layouts.app>