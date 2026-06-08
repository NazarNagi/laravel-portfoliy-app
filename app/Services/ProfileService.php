<?php
namespace App\Services;

use App\Models\Profile;

class ProfileService
{
    public function updateProfile(int $userId, array $data)
    {
        $profile = Profile::firstOrCreate(['user_id' => $userId]);
        $profile->update($data);
        return $profile;
    }
}