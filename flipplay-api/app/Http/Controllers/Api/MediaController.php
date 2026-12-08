<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreMediaRequest;
use App\Http\Requests\UpdateMediaRequest;
use App\Http\Resources\MediaResource;
use App\Models\Media;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage;

class MediaController extends Controller
{
    // Public catalog: everyone may browse media.
    public function index(Request $request): AnonymousResourceCollection
    {
        $query = Media::query()->with('users');

        if ($request->filled('search')) {
            $query->where('title', 'like', '%' . (string) $request->input('search') . '%');
        }

        if ($request->filled('type')) {
            $query->where('type', (string) $request->input('type'));
        }

        return MediaResource::collection($query->latest()->paginate(12)->withQueryString());
    }

    public function show(Media $media): MediaResource
    {
        return new MediaResource($media->load('users'));
    }

    public function store(StoreMediaRequest $request): JsonResponse
    {
        $data = $request->safe()->except(['cover']);

        if ($request->hasFile('cover')) {
            $data['cover_path'] = $request->file('cover')->store('media-covers', 'public');
        }

        $media = Media::create($data);

        return (new MediaResource($media->load('users')))->response()->setStatusCode(201);
    }

    public function update(UpdateMediaRequest $request, Media $media): MediaResource
    {
        $data = $request->safe()->except(['cover']);

        if ($request->hasFile('cover')) {
            if ($media->cover_path) {
                Storage::disk('public')->delete($media->cover_path);
            }
            $data['cover_path'] = $request->file('cover')->store('media-covers', 'public');
        }

        $media->update($data);

        return new MediaResource($media->load('users'));
    }

    public function destroy(Media $media): JsonResponse
    {
        if ($media->cover_path) {
            Storage::disk('public')->delete($media->cover_path);
        }

        $media->delete();

        return response()->json(['message' => 'Media berhasil dihapus.']);
    }
}
