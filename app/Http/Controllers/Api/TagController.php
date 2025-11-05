<?php

namespace App\Http\Controllers\Api;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Tag;
use App\Http\Requests\StoreTagRequest;
use App\Http\Requests\UpdateTagRequest;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Str;


class TagController extends Controller
{
    public function store(StoreTagRequest $request): JsonResponse
    {
        $validated = $request->validated();
        $tag = Tag::create([
            'name' => $validated['name'],
        ]);

        return response()->json([
            'message' => 'Tag created successfully',
            'data'    => $tag
        ], 201); // 201 Created
    }

    public function update(UpdateTagRequest $request, $id): JsonResponse
    {
        $tag = Tag::findOrFail($id);
        $validated = $request->validated();
        
        $tag->update([
            'name' => $validated['name'],
        ]);

        return response()->json([
            'message' => 'Tag updated successfully',
            'data'    => $tag
        ]);
    }
}
