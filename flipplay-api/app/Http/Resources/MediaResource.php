<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class MediaResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'type' => $this->type,
            'genre' => $this->genre,
            'description' => $this->description,
            'cover_url' => $this->cover_path
                ? Storage::disk('public')->url($this->cover_path)
                : $this->cover_url,
            'release_year' => $this->release_year,
            'created_at' => $this->created_at?->toISOString(),
            'updated_at' => $this->updated_at?->toISOString(),
            'users' => UserSummaryResource::collection($this->whenLoaded('users')),
        ];
    }
}
