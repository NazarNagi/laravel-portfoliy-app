<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;

class User extends Authenticatable
{
    use HasFactory, Notifiable, SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'name',
        'username',
        'email',
        'password',
        'user_role',
        'user_status',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function profile()
    {
        return $this->hasOne(Profile::class);
    }
    public function blogs()
    {
        return $this->hasMany(Blog::class);
    }
    public function projects()
    {
        return $this->hasMany(Project::class);
    }
    public function courses()
    {
        return $this->hasMany(Course::class);
    }
    public function certifications()
    {
        return $this->hasMany(Certification::class);
    }
    public function media()
    {
        return $this->hasMany(Media::class, 'uploaded_by');
    }
    public function contactMessages()
    {
        return $this->hasMany(ContactMessage::class);
    }
}
