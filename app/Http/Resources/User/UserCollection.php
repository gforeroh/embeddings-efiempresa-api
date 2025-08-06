<?php

namespace App\Http\Resources\User;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;
use Illuminate\Support\Str;

class UserCollection extends ResourceCollection
{
    /**
     * Transform the resource collection into an array.
     *
     * @return array<int|string, mixed>
     */
    public function toArray(Request $request): array
    {
        // return parent::toArray($request);
        return [
            'users' => $this->collection,
            'pagination' => [
                'total' => $this->total(),
                'count' => $this->count(),
                'per_page' => $this->perPage(),
                'current_page' => $this->currentPage(),
                'total_pages' => $this->lastPage(),
                'has_more_pages' => $this->hasMorePages(),
                'path' => Str::after($this->path(), request()->getSchemeAndHttpHost()),
                'next_page_url' => $this->nextPageUrl() ? Str::after($this->nextPageUrl(), request()->getSchemeAndHttpHost()) : null,
                'prev_page_url' => $this->previousPageUrl() ? Str::after($this->previousPageUrl(), request()->getSchemeAndHttpHost()) : null,
            ]
        ];
    }
}
