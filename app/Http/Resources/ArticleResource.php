<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ArticleResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @param  Request  $request
     * @return array
     */
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'description' => $this->description,
            'price' => $this->price,
            'status' => $this->whenNotNull($this->status),
            'images' => $this->whenLoaded('images', function () {
                return $this->images->map(function ($image) {
                    return [
                        'id' => $image->id,
                        'url' => $this->formatImageUrl($image->url),
                        'created_at' => $image->created_at->toIso8601String(),
                    ];
                });
            }),
            'user' => $this->whenLoaded('user', function () {
                return [
                    'id' => $this->user->id,
                    'name' => $this->user->name,
                    'email' => $this->user->email,
                ];
            }),
            'created_at' => $this->created_at->toIso8601String(),
            'updated_at' => $this->updated_at->toIso8601String(),
        ];
    }

    /**
     * Format image URL to always return absolute URL
     *
     * @param  string|null  $url
     * @return string|null
     */
    private function formatImageUrl(?string $url): ?string
    {
        if (empty($url)) {
            return null;
        }

        // If already a full URL, return as-is
        if (filter_var($url, FILTER_VALIDATE_URL)) {
            return $url;
        }

        // Remove storage prefix if present
        $path = str_replace('storage/', '', ltrim($url, '/'));

        // Generate full URL using the storage disk
        return \Storage::url($path);
    }
}