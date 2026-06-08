<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Certification extends Model
{
    use \Illuminate\Database\Eloquent\SoftDeletes;
    protected $fillable = [
        'user_id',
        'name',
        'issuing_organization',
        'issue_date',
        'expiration_date',
        'cert_url',
        'certification_status',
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
