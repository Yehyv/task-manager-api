<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TaskResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
        'id'          => $this->id,
        'title'       => $this->title,
        'description' => $this->description,
        'priority'    => $this->priority,
        'category_id' => $this->category_id,
        'due_date'    => $this->due_date,
        'completed'   => $this->completed,
        'image_url'   => $this->image_url,
        'created_at'  => $this->created_at,
        'updated_at'  => $this->updated_at,
        'category'    => new CategoryResource($this->whenLoaded('category')),
    ];
    }
}
