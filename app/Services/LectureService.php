<?php
namespace App\Services;

use App\Models\Lecture;

class LectureService
{
    public function createLecture(array $data)
    {
        return Lecture::create($data);
    }

    public function updateLecture(Lecture $lecture, array $data)
    {
        $lecture->update($data);
        return $lecture;
    }
}