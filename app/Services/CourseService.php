<?php
namespace App\Services;

use App\Models\Course;

class CourseService
{
    public function createCourse(array $data, int $userId)
    {
        $data['user_id'] = $userId;
        return Course::create($data);
    }

    public function updateCourse(Course $course, array $data)
    {
        $course->update($data);
        return $course;
    }
}