<?php

namespace App\Http\Controllers\Api;

use App\Enums\PomodoroSessionStatus;
use App\Enums\PomodoroSessionType;
use App\Http\Requests\Pomodoro\CompletePomodoroSessionRequest;
use App\Http\Requests\Pomodoro\StorePomodoroSessionRequest;
use App\Http\Resources\PomodoroSessionResource;
use App\Models\PomodoroSession;
use App\Models\Todo;
use App\Services\PomodoroService;
use App\Services\ProgressService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class PomodoroSessionController extends Controller
{
    public function __construct(
        private readonly PomodoroService $pomodoro,
        private readonly ProgressService $progress,
    ) {}

    public function index(Request $request): JsonResponse
    {
        $query = PomodoroSession::query()
            ->forUser($this->user($request))
            ->latest('started_at');

        if ($status = $request->query('status')) {
            $query->where('status', $status);
        }

        if ($type = $request->query('session_type')) {
            $query->where('session_type', $type);
        }

        $sessions = $query->paginate($request->integer('per_page', 15));

        return $this->success([
            'sessions' => PomodoroSessionResource::collection($sessions),
            'meta' => [
                'current_page' => $sessions->currentPage(),
                'last_page' => $sessions->lastPage(),
                'per_page' => $sessions->perPage(),
                'total' => $sessions->total(),
            ],
        ]);
    }

    public function store(StorePomodoroSessionRequest $request): JsonResponse
    {
        $user = $this->user($request);

        if (PomodoroSession::query()->forUser($user)->inProgress()->exists()) {
            throw ValidationException::withMessages([
                'session' => ['You already have an active pomodoro session.'],
            ]);
        }

        if ($todoId = $request->validated('todo_id')) {
            Todo::query()->forUser($user)->findOrFail($todoId);
        }

        $settings = $this->pomodoro->settingsFor($user);
        $sessionType = PomodoroSessionType::from($request->validated('session_type'));

        $isCompleted = $request->boolean('completed');
        $status = $isCompleted ? PomodoroSessionStatus::Completed : PomodoroSessionStatus::InProgress;
        $plannedDuration = $this->pomodoro->plannedDurationSeconds(
            $settings,
            $sessionType,
            $request->validated('planned_duration_seconds'),
        );
        $actualDuration = $isCompleted ? $plannedDuration : null;

        $session = PomodoroSession::query()->create([
            'user_id' => $user->id,
            'todo_id' => $todoId,
            'session_type' => $sessionType,
            'planned_duration_seconds' => $plannedDuration,
            'actual_duration_seconds' => $actualDuration,
            'status' => $status,
            'notes' => $request->validated('notes'),
            'started_at' => $isCompleted ? now()->subSeconds($plannedDuration) : now(),
            'ended_at' => $isCompleted ? now() : null,
        ]);

        if ($isCompleted) {
            if ($sessionType === PomodoroSessionType::Focus) {
                $this->progress->recordPomodoroCompleted($user, $session->fresh());
            } else {
                $this->progress->recordActivity($user);
            }
        }

        return $this->success(
            ['session' => new PomodoroSessionResource($session->fresh())],
            $isCompleted ? 'Pomodoro session completed.' : 'Pomodoro session started.',
            201,
        );
    }

    public function show(Request $request, int $session): JsonResponse
    {
        return $this->success([
            'session' => new PomodoroSessionResource($this->findPomodoroSession($request, $session)),
        ]);
    }

    public function complete(CompletePomodoroSessionRequest $request, int $session): JsonResponse
    {
        $model = $this->findPomodoroSession($request, $session);

        if ($model->status !== PomodoroSessionStatus::InProgress) {
            return $this->error('Session is not in progress.', 422);
        }

        $actual = $request->validated('actual_duration_seconds')
            ?? (int) $model->started_at->diffInSeconds(now());

        $model->update([
            'actual_duration_seconds' => $actual,
            'status' => PomodoroSessionStatus::Completed,
            'ended_at' => now(),
        ]);

        $user = $this->user($request);

        if ($model->session_type === PomodoroSessionType::Focus) {
            $this->progress->recordPomodoroCompleted($user, $model->fresh());
        } else {
            $this->progress->recordActivity($user);
        }

        return $this->success(
            ['session' => new PomodoroSessionResource($model->fresh())],
            'Pomodoro session completed.',
        );
    }

    public function cancel(Request $request, int $session): JsonResponse
    {
        $model = $this->findPomodoroSession($request, $session);

        if ($model->status !== PomodoroSessionStatus::InProgress) {
            return $this->error('Session is not in progress.', 422);
        }

        $model->update([
            'status' => PomodoroSessionStatus::Cancelled,
            'ended_at' => now(),
            'actual_duration_seconds' => (int) $model->started_at->diffInSeconds(now()),
        ]);

        return $this->success(
            ['session' => new PomodoroSessionResource($model->fresh())],
            'Pomodoro session cancelled.',
        );
    }
}
