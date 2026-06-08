<?php
namespace App\Services;

use App\Models\Certification;

class CertificationService
{
    public function createCertification(array $data, int $userId)
    {
        $data['user_id'] = $userId;
        return Certification::create($data);
    }

    public function updateCertification(Certification $cert, array $data)
    {
        $cert->update($data);
        return $cert;
    }
}