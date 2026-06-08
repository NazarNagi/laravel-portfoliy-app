<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lecture extends Model
{
    use \Illuminate\Database\Eloquent\SoftDeletes;
    protected $fillable = [
        'course_id',
        'title',
        'content',
        'order_index',
        'lecture_status',
    ];

    public function course()
    {
        return $this->belongsTo(Course::class);
    }

    //

    public function media()
    {
        return $this->morphToMany(Media::class, 'entity', 'entity_media')->withPivot('role');
    }
}
