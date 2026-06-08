<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Project extends Model
{
    use \Illuminate\Database\Eloquent\SoftDeletes;
    protected $fillable = [
        'user_id',
        'name',
        'description',
        'repository_url',
        'live_url',
        'start_date',
        'end_date',
        'project_status',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
    public function mentionedInPosts()
    {
        return $this->belongsToMany(Post::class, 'post_project_mention')->withPivot('mention_context', 'mentioned_at');
    }

    //

    public function media()
    {
        return $this->morphToMany(Media::class, 'entity', 'entity_media')->withPivot('role');
    }
}
