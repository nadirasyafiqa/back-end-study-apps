<?php

namespace App\Http\Controllers\Api\Concerns;

use App\Models\MindMap;
use App\Models\PomodoroSession;
use App\Models\Todo;
use App\Models\User;
use Illuminate\Http\Request;

trait FindsUserResources
{
    protected function user(Request $request): User
    {
        return $request->user();
    }

    protected function findTodo(Request $request, int $todo): Todo
    {
        return Todo::query()->forUser($this->user($request))->findOrFail($todo);
    }

    protected function findPomodoroSession(Request $request, int $session): PomodoroSession
    {
        return PomodoroSession::query()->forUser($this->user($request))->findOrFail($session);
    }



    protected function findMindMap(Request $request, int $mindMap): MindMap
    {
        return MindMap::query()->forUser($this->user($request))->findOrFail($mindMap);
    }
}
