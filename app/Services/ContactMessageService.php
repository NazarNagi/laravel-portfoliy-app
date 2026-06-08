<?php
namespace App\Services;

use App\Models\ContactMessage;

class ContactMessageService
{
    public function createMessage(array $data, int $userId)
    {
        $data['user_id'] = $userId;
        return ContactMessage::create($data);
    }
}