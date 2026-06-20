<?php

namespace App\Http\Resources;

use Illuminate\Http\Resources\Json\JsonResource;

class BlogCategoryResource extends JsonResource
{
    public function toArray($request)
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'full_name' => $this->full_name, // Hierarchical name like "Parent > Child"
            'slug' => $this->slug,
            'description' => $this->description,
            'color_code' => $this->color_code,
            'is_featured' => $this->is_featured,
            'parent_id' => $this->parent_id,
            'image' => $this->image_url,
        ];
    }
}
