<?php

namespace App\DTOs;

use Illuminate\Http\Request;

class PrescriptionDTO
{
    public function __construct(
        public readonly int $user_id,
        public readonly string $file_path,
        public readonly ?string $notes = null,
    ) {}

    public static function fromRequest(Request $request): self
    {
        return new self(
            user_id: $request->user()->id,
            file_path: $request->input('file_path'),
            notes: $request->input('notes'),
        );
    }

    public function toArray(): array
    {
        return [
            'user_id' => $this->user_id,
            'file_path' => $this->file_path,
            'notes' => $this->notes,
            'status' => 'pending',
        ];
    }
}
