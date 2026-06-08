<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    use \Illuminate\Database\Eloquent\SoftDeletes;
    protected $fillable = [
        'blog_id',
        'title',
        'slug',
        'content',
        'publish_state',
        'post_status',
        'published_at',
    ];

    public function blog()
    {
        return $this->belongsTo(Blog::class);
    }
    public function mentionedProjects()
    {
        return $this->belongsToMany(Project::class, 'post_project_mention')->withPivot('mention_context', 'mentioned_at');
    }

    //

    public function media()
    {
        return $this->morphToMany(Media::class, 'entity', 'entity_media')->withPivot('role');
    }
}
