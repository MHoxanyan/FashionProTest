<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CommentResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->resource->id,
            'post_id' => $this->resource->post_id,
            'user_id' => $this->resource->user_id,
            'content' => $this->resource->content,
            'created_at' => $this->resource->created_at,
        ];
    }
}
