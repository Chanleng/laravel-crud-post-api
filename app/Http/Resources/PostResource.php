<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PostResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'content' => $this->content,
            'featured_image' => $this->featured_image,
            'category' => new CategoryResource($this->whenLoaded('category')),
            'post_by' => new AuthResource($this->whenLoaded('user')),
            'status' => $this->status,
            'published_at' => $this->published_at
        ];
    }
}
