<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\Pomodoro\UpdatePomodoroSettingRequest;
use App\Http\Resources\PomodoroSettingResource;
use App\Services\PomodoroService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PomodoroSettingController extends Controller
{
    public function __construct(
        private readonly PomodoroService $pomodoro,
    ) {}

    public function show(Request $request): JsonResponse
    {
        $settings = $this->pomodoro->settingsFor($this->user($request));

        return $this->success([
            'settings' => new PomodoroSettingResource($settings),
        ]);
    }

    public function update(UpdatePomodoroSettingRequest $request): JsonResponse
    {
        $settings = $this->pomodoro->settingsFor($this->user($request));
        $settings->update($request->validated());

        return $this->success(
            ['settings' => new PomodoroSettingResource($settings->fresh())],
            'Pomodoro settings updated.',
        );
    }
}
