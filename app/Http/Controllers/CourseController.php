<?php

namespace App\Http\Controllers;

use App\Models\Course;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\Gate;

class CourseController extends Controller
{
    public function index(Request $request)
    {
        // Admin can view all courses.
        // Regular users can only view their own courses.
        $courses = $request->user()->role === 'admin'
            ? Course::latest()->get()
            : $request->user()->courses()->latest()->get();

        return view('course.list', compact('courses'));
    }

    public function create()
    {
        return view('course.create');
    }

    public function store(Request $request)
    {
        // Validate the submitted course data.
        $validated = $request->validate($this->rules());

        // Create a course belonging to the authenticated user.
        $course = $request->user()->courses()->create($validated);

        return redirect()
            ->route('courses.index')
            ->with('success', "Course {$course->name} created successfully!");
    }

    public function show(Course $course)
    {
        // Only the course owner or admin can view this course.
        Gate::authorize('manage-course', $course);

        return view('course.detail', [
            'course' => $course,
        ]);
    }

    public function edit(Course $course)
    {
        // Only the course owner or admin can access the edit form.
        Gate::authorize('manage-course', $course);

        return view('course.edit', [
            'course' => $course,
        ]);
    }

    public function update(Request $request, Course $course)
    {
        // Check authorization before updating the course.
        Gate::authorize('manage-course', $course);

        // Validate the submitted data.
        $validated = $request->validate($this->rules());

        // Update the existing course.
        $course->update($validated);

        return redirect()
            ->route('courses.show', $course)
            ->with('success', 'Course updated successfully!');
    }

    public function destroy(Course $course)
    {
        // Check authorization before deleting the course.
        Gate::authorize('manage-course', $course);

        $course->delete();

        return redirect()
            ->route('courses.index')
            ->with('success', 'Course deleted successfully!');
    }

    private function rules(): array
    {
        return [
            'name' => 'required|string|max:255',

            'description' => 'nullable|string',

            'duration' => 'required|integer|min:1',

            'fee' => 'required|numeric|min:0',

            'difficulty' => [
                'required',
                Rule::in(['Easy', 'Medium', 'Hard']),
            ],

            'is_active' => 'boolean',
        ];
    }
}