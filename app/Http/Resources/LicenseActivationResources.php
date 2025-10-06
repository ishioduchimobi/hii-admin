<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class LicenseActivationResources extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        // return parent::toArray($request);
        return [
            'id' => $this->id,
            'number' => $this->number,
            'type' => $this->typeStatus($this->type),
            'time' => $this->time,
            'date' => $this->date,
            'created_at' => $this->created_at,
        ];
    }

    public function typeStatus($type){
        if($type == 1){
            return 'Server';
        } elseif($type == 0){
            return 'Client';
        } else{
            return 'Unknown';
        }
    }
}
