<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\MindMap\StoreMindMapRequest;
use App\Http\Requests\MindMap\UpdateMindMapRequest;
use App\Http\Resources\MindMapResource;
use App\Models\MindMap;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MindMapController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $query = MindMap::query()->forUser($this->user($request))->latest();

        if ($request->boolean('favorites')) {
            $query->favorites();
        }

        if ($search = $request->query('search')) {
            $query->where('title', 'like', "%{$search}%");
        }

        $maps = $query->paginate($request->integer('per_page', 15));

        return $this->success([
            'mind_maps' => MindMapResource::collection($maps),
            'meta' => [
                'current_page' => $maps->currentPage(),
                'last_page' => $maps->lastPage(),
                'per_page' => $maps->perPage(),
                'total' => $maps->total(),
            ],
        ]);
    }

    public function store(StoreMindMapRequest $request): JsonResponse
    {
        $data = $request->validated();

        $map = MindMap::query()->create([
            'user_id' => $this->user($request)->id,
            'title' => $data['title'],
            'description' => $data['description'] ?? null,
            'graph_data' => $data['graph_data'] ?? MindMap::emptyGraph(),
            'viewport' => $data['viewport'] ?? null,
            'is_favorite' => $data['is_favorite'] ?? false,
        ]);

        return $this->success(
            ['mind_map' => new MindMapResource($map)],
            'Mind map created successfully.',
            201,
        );
    }

    public function show(Request $request, int $mindMap): JsonResponse
    {
        return $this->success([
            'mind_map' => new MindMapResource($this->findMindMap($request, $mindMap)),
        ]);
    }

    public function update(UpdateMindMapRequest $request, int $mindMap): JsonResponse
    {
        $model = $this->findMindMap($request, $mindMap);
        $model->update($request->validated());

        return $this->success(
            ['mind_map' => new MindMapResource($model->fresh())],
            'Mind map updated successfully.',
        );
    }

    public function destroy(Request $request, int $mindMap): JsonResponse
    {
        $this->findMindMap($request, $mindMap)->delete();

        return $this->success(message: 'Mind map deleted successfully.');
    }

    public function toggleFavorite(Request $request, int $mindMap): JsonResponse
    {
        $model = $this->findMindMap($request, $mindMap);
        $model->update(['is_favorite' => !$model->is_favorite]);

        return $this->success(
            ['mind_map' => new MindMapResource($model->fresh())],
            'Mind map favorite status updated successfully.',
        );
    }
}
