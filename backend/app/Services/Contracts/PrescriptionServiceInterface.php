<?php

namespace App\Services\Contracts;

use App\DTOs\PrescriptionDTO;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Http\UploadedFile;

interface PrescriptionServiceInterface
{
    public function uploadPrescription(PrescriptionDTO $dto, UploadedFile $file): array;
    public function getUserPrescriptions(Request $request): LengthAwarePaginator;
    public function getPrescriptionById(int $id): ?array;
    public function verifyPrescription(int $id): array;
    public function rejectPrescription(int $id, string $reason): bool;
    public function deletePrescription(int $id): bool;
}
