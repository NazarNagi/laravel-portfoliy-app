<?php
namespace App\Services;

use App\Models\Project;
use Illuminate\Support\Facades\DB;

class ProjectService
{
    protected $mediaService;

    public function __construct(MediaService $mediaService)
    {
        $this->mediaService = $mediaService;
    }

    public function createProject(array $data, int $userId, array $files = [])
    {
        return DB::transaction(function () use ($data, $userId, $files) {
            $data['user_id'] = $userId;
            $project = Project::create($data);
            $this->handleMediaUploads($project, $files);
            return $project;
        });
    }

    public function updateProject(Project $project, array $data, array $files = [])
    {
        return DB::transaction(function () use ($project, $data, $files) {
            $project->update($data);
            $this->handleMediaUploads($project, $files);
            return $project;
        });
    }

    private function handleMediaUploads(Project $project, array $files)
    {
        // Media handling logic
    }
}