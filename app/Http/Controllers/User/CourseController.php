<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Course;
use App\Http\Requests\StoreCourseRequest;
use App\Http\Requests\UpdateCourseRequest;
use Illuminate\Support\Facades\Auth;
use App\Traits\HandlesMediaUploads;

class CourseController extends Controller
{
    use HandlesMediaUploads;

    public function index()
    {
        return redirect()->route('dashboard');
    }

    public function create()
    {
        return view('custom.user.OwnerView.Course.crud');
    }

    public function store(StoreCourseRequest $request)
    {
        $data = $request->validated();
        $data['user_id'] = Auth::id();
        $model = Course::create($data);
        if ($request->hasFile('course_cover')) {
            $this->handleMediaUpload($model, $request->file('course_cover'), 'course_cover');
        }

        return redirect()->route('dashboard', ['page' => 'courses'])->with('success', 'Course created successfully.');
    }

    public function show(string $id)
    {
        $course = Course::findOrFail($id);
        if ($course->user_id !== Auth::id()) abort(403);
        return redirect()->route('portfolio.course.show', ['username' => Auth::user()->username, 'course' => $course->id]);
    }

    public function edit(string $id)
    {
        $course = Course::findOrFail($id);
        if ($course->user_id !== Auth::id()) abort(403);
        return view('custom.user.OwnerView.Course.crud', compact('course'));
    }

    public function update(UpdateCourseRequest $request, string $id)
    {
        $course = Course::findOrFail($id);
        if ($course->user_id !== Auth::id()) abort(403);
        $data = $request->validated();
        $course->update($data);
        if ($request->hasFile('course_cover')) {
            $this->replaceMedia($course, $request->file('course_cover'), 'course_cover');
        }

        return redirect()->route('dashboard', ['page' => 'courses'])->with('success', 'Course updated successfully.');
    }

    public function destroy(string $id)
    {
        $course = Course::findOrFail($id);
        if ($course->user_id !== Auth::id()) abort(403);
        $course->delete();
        return redirect()->route('dashboard', ['page' => 'courses'])->with('success', 'Course deleted successfully.');
    }
}
