<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Lecture;
use App\Http\Requests\StoreLectureRequest;
use App\Http\Requests\UpdateLectureRequest;
use Illuminate\Support\Facades\Auth;
use App\Traits\HandlesMediaUploads;

class LectureController extends Controller
{
    use HandlesMediaUploads;

    public function index()
    {
        return redirect()->route('dashboard');
    }

    public function create()
    {
        return view('custom.user.OwnerView.Lecture.crud');
    }

    public function store(StoreLectureRequest $request)
    {
        $data = $request->validated();
        $model = Lecture::create($data);
        if ($request->hasFile('lecture_video')) {
            $this->handleMediaUpload($model, $request->file('lecture_video'), 'lecture_video');
        }
        if ($request->hasFile('lecture_files')) {
            foreach ($request->file('lecture_files') as $fileItem) {
                $this->handleMediaUpload($model, $fileItem, 'lecture_files');
            }
        }

        return redirect()->route('dashboard', ['page' => 'courses'])->with('success', 'Lecture created successfully.');
    }

    public function show(string $id)
    {
        $lecture = Lecture::findOrFail($id);
        if ($lecture->course->user_id !== Auth::id()) abort(403);
        return redirect()->route('portfolio.lecture.show', ['username' => Auth::user()->username, 'lecture' => $lecture->id]);
    }

    public function edit(string $id)
    {
        $lecture = Lecture::findOrFail($id);
        if ($lecture->course->user_id !== Auth::id()) abort(403);
        return view('custom.user.OwnerView.Lecture.crud', compact('lecture'));
    }

    public function update(UpdateLectureRequest $request, string $id)
    {
        $lecture = Lecture::findOrFail($id);
        if ($lecture->course->user_id !== Auth::id()) abort(403);
        $data = $request->validated();
        $lecture->update($data);
        if ($request->hasFile('lecture_video')) {
            $this->replaceMedia($lecture, $request->file('lecture_video'), 'lecture_video');
        }
        if ($request->hasFile('lecture_files')) {
            foreach ($request->file('lecture_files') as $fileItem) {
                $this->handleMediaUpload($lecture, $fileItem, 'lecture_files');
            }
        }

        return redirect()->route('dashboard', ['page' => 'courses'])->with('success', 'Lecture updated successfully.');
    }

    public function destroy(string $id)
    {
        $lecture = Lecture::findOrFail($id);
        if ($lecture->course->user_id !== Auth::id()) abort(403);
        $lecture->delete();
        return redirect()->route('dashboard', ['page' => 'courses'])->with('success', 'Lecture deleted successfully.');
    }
}
