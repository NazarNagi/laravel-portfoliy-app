<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Project;
use App\Http\Requests\StoreProjectRequest;
use App\Http\Requests\UpdateProjectRequest;
use Illuminate\Support\Facades\Auth;
use App\Traits\HandlesMediaUploads;

class ProjectController extends Controller
{
    use HandlesMediaUploads;

    public function index()
    {
        return redirect()->route('dashboard');
    }

    public function create()
    {
        return view('custom.user.OwnerView.Project.crud');
    }

    public function store(StoreProjectRequest $request)
    {
        $data = $request->validated();
        $data['user_id'] = Auth::id();
        $model = Project::create($data);

        if ($request->hasFile('main_cover')) {
            $this->handleMediaUpload($model, $request->file('main_cover'), 'main_cover');
        }

        if ($request->hasFile('gallery_images')) {
            foreach ($request->file('gallery_images') as $image) {
                $this->handleMediaUpload($model, $image, 'gallery');
            }
        }

        return redirect()->route('dashboard', ['page' => 'projects'])->with('success', 'Project created successfully.');
    }

    public function show(string $id)
    {
        $project = Project::findOrFail($id);
        if ($project->user_id !== Auth::id()) abort(403);
        return redirect()->route('portfolio.project.show', ['username' => Auth::user()->username, 'project' => $project->id]);
    }

    public function edit(string $id)
    {
        $project = Project::findOrFail($id);
        if ($project->user_id !== Auth::id()) abort(403);
        return view('custom.user.OwnerView.Project.crud', compact('project'));
    }

    public function update(UpdateProjectRequest $request, string $id)
    {
        $project = Project::findOrFail($id);
        if ($project->user_id !== Auth::id()) abort(403);
        $data = $request->validated();
        $project->update($data);

        if ($request->hasFile('main_cover')) {
            $this->replaceMedia($project, $request->file('main_cover'), 'main_cover');
        }

        if ($request->hasFile('gallery_images')) {
            foreach ($request->file('gallery_images') as $image) {
                $this->handleMediaUpload($project, $image, 'gallery');
            }
        }

        return redirect()->route('dashboard', ['page' => 'projects'])->with('success', 'Project updated successfully.');
    }

    public function destroy(string $id)
    {
        $project = Project::findOrFail($id);
        if ($project->user_id !== Auth::id()) abort(403);
        $project->delete();
        return redirect()->route('dashboard', ['page' => 'projects'])->with('success', 'Project deleted successfully.');
    }
}
