<?php

namespace App\Http\Resources\Query;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class QueryResource extends JsonResource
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
            "id" => $this->id,
            "document_id" => $this->document_id,
            "page_number" => $this->page_number,
            "content" => $this->content,
            "document" => isset($this->document) ? [
                "name" => $this->document->name,
                "path" => $this->document->path ? asset('storage/' . collect(explode('/', $this->document->path))->map('rawurlencode')->implode('/')) : null,
            ] : null,
            "similarity" => $this->similarity,
            "created_at" => $this->created_at,
        ];
    }
}
