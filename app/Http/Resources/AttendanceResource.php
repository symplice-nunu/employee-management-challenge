<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AttendanceResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'employee' => EmployeeResource::make($this->whenLoaded('employee')),
            'employee_id' => $this->employee_id,
            'date' => $this->date->format('Y-m-d'),
            'clock_in' => $this->clock_in?->format('Y-m-d H:i:s'),
            'clock_out' => $this->clock_out?->format('Y-m-d H:i:s'),
            'duration' => $this->duration,
            'status' => $this->status,
            'notes' => $this->notes,
            'is_clocked_in' => $this->is_clocked_in,
            'created_at' => $this->created_at->toISOString(),
            'updated_at' => $this->updated_at->toISOString(),
        ];
    }
}