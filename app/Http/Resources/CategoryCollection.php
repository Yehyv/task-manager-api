<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

class CategoryCollection extends ResourceCollection
{
    /**
     * Transform the resource collection into an array.
     *
     * @return array<int|string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
        'data' => CategoryResource::collection($this->collection),
        'pagination' => [
            'page'       => $this->currentPage(),
            'limit'      => $this->perPage(),
            'total'      => $this->total(),
            'totalPages' => $this->lastPage(),
            'hasNext'    => $this->hasMorePages(),
            'hasPrev'    => $this->currentPage() > 1,
        ]
        ];
    }
    public function toResponse($request)
    {
        return response()->json($this->toArray($request));
    }
}
