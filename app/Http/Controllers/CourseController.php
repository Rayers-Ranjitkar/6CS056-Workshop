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

    public function search(Request $request)
    {
        $search = $request->query('search', ''); // get the value of search = /courses/search?search=laravel , makes $search = laravel and second value " " is default value if nothing is provided

        $user = $request->user(); //admin or normal user? This retrieves the currently logged-in user's information and stores it inside the $user variable. //Laravel returns the currently logged-in user as an object of the User class, user class which is defined in user.php so, Since $user is an object of this User class, it can access the methods defined inside that class. so $user->courses(); this calls  courses() method form the user class

        $query = $user->is_admin
            ? Course::query() // All courses // This creates an Eloquent Query Builder for the courses table. // SELECT * FROM Course (this table bata select all) // ClassName::methodName(); // query() = method inside where this is returned SELECT * FROm
            : $user->courses();// Own courses only //SELECT * FROM courses WHERE user_id = 5 // ans of this is above: how does $user have the method courses() to call , because it is the object of user.php class as Laravel returns the currently logged-in user as an object of the User class in this line:  $user = $request->user(); 

        if ($search !== '') {
            $query->where('name', 'like', '%' . $search . '%'); //WHERE name LIKE '%Laravel%'
        }

        $courses = $query->latest()->get(); //runs the query

        return response()->json($courses); //returning a JSON data, previous we returned courses -> return view('course.list', compact('courses'));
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