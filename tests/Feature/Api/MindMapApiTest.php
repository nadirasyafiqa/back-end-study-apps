<?php

namespace Tests\Feature\Api;

use App\Models\MindMap;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MindMapApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_manage_mind_maps(): void
    {
        $user = $this->actingAsApiUser();

        $create = $this->apiPost('/mind-maps', [
            'title' => 'Laravel Architecture',
            'graph_data' => [
                'nodes' => [
                    ['id' => 'n1', 'label' => 'Routes', 'x' => 0, 'y' => 0],
                ],
                'edges' => [],
            ],
        ], $user);

        $this->assertApiSuccess($create, 201);
        $mapId = $create->json('data.mind_map.id');

        $this->apiGet('/mind-maps?favorites=0', $user)
            ->assertJsonPath('data.meta.total', 1);

        $this->apiPut("/mind-maps/{$mapId}", [
            'is_favorite' => true,
            'viewport' => ['x' => 0, 'y' => 0, 'zoom' => 1],
        ], $user)->assertJsonPath('data.mind_map.is_favorite', true);

        $this->apiDelete("/mind-maps/{$mapId}", $user);
        $this->assertDatabaseMissing('mind_maps', ['id' => $mapId]);
    }

    public function test_user_cannot_access_another_users_mind_map(): void
    {
        $owner = $this->actingAsApiUser();
        $other = $this->actingAsApiUser();

        $map = MindMap::query()->create([
            'user_id' => $owner->id,
            'title' => 'Private map',
            'graph_data' => MindMap::emptyGraph(),
        ]);

        $this->apiGet("/mind-maps/{$map->id}", $other)->assertStatus(404);
    }
}
