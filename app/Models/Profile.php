<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Profile extends Model
{
    protected $fillable = [
        'user_id',
        'title',
        'about_info',
        'contact_email',
        'github_username',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    //

    public function media()
    {
        return $this->morphToMany(Media::class, 'entity', 'entity_media')->withPivot('role');
    }
}
