<?php

namespace App\Http\Resources;

use App\Models\Software\SubscriptionFeature;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductResources extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        // return parent::toArray($request);

        // get subscription features
        $subscriptionFeatures = SubscriptionFeature::where('subscription_id', $this->id)
            ->where('status',1)
            ->where('deleted_at',0)
            ->get();

        return [
            'id' => $this->id,
            'name' => $this->name,
            'amount' => $this->amount,
            'max_user' => $this->max_user,
            'duration' => $this->duration_type,
            'duration_number' => $this->duration,
            'features' => $subscriptionFeatures,
        ];
    }
}
