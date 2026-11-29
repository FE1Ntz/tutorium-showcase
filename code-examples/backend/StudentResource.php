<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class StudentResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        $profile = $this->student_account_id ? $this->account?->studentProfile : null;

        return [
            'id' => $this->id,
            'name' => $this->displayName(),
            'description' => $this->description,
            'first_name' => $profile?->first_name ?? $this->first_name,
            'last_name' => $profile?->last_name ?? $this->last_name,
            'school_level' => $profile?->school_level ?? $this->school_level,
            'student_account_id' => $this->student_account_id,
            'invitation_status' => $this->invitationStatus(),
            'invitation_expires_at' => $this->latestInvitation?->expires_at?->toIso8601String(),
            'collaboration_ended_at' => $this->collaboration_ended_at?->toIso8601String(),
        ];
    }
}
