<?php

namespace App\Http\Controllers\Api;

use App\Http\Requests\Todo\StoreTodoRequest;
use App\Http\Requests\Todo\UpdateTodoRequest;
use App\Http\Resources\TodoResource;
use App\Models\Todo;
use App\Services\ProgressService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TodoController extends Controller
{
    public function __construct(
        private readonly ProgressService $progress,
    ) {}

    public function index(Request $request): JsonResponse
    {
        $query = Todo::query()->forUser($this->user($request))->latest();

        if ($request->has('completed')) {
            $request->boolean('completed')
                ? $query->completed()
                : $query->pending();
        }

        if ($request->boolean('overdue')) {
            $query->overdue();
        }

        if ($priority = $request->query('priority')) {
            $query->where('priority', $priority);
        }

        if ($dueBefore = $request->query('due_before')) {
            $query->where('due_at', '<=', $dueBefore);
        }

        if ($dueAfter = $request->query('due_after')) {
            $query->where('due_at', '>=', $dueAfter);
        }

        if ($search = $request->query('search')) {
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $todos = $query->paginate($request->integer('per_page', 15));

        return $this->success([
            'todos' => TodoResource::collection($todos),
            'meta' => [
                'current_page' => $todos->currentPage(),
                'last_page' => $todos->lastPage(),
                'per_page' => $todos->perPage(),
                'total' => $todos->total(),
            ],
        ]);
    }

    public function store(StoreTodoRequest $request): JsonResponse
    {
        $data = $request->validated();
        $wasCompleted = (bool) ($data['is_completed'] ?? false);

        $todo = Todo::query()->create([
            ...$data,
            'user_id' => $this->user($request)->id,
            'is_completed' => $wasCompleted,
            'completed_at' => $wasCompleted ? now() : null,
        ]);

        if ($wasCompleted) {
            $this->progress->recordTodoCompleted($this->user($request));
        }

        return $this->success(
            ['todo' => new TodoResource($todo)],
            'Todo created successfully.',
            201,
        );
    }

    public function show(Request $request, int $todo): JsonResponse
    {
        return $this->success([
            'todo' => new TodoResource($this->findTodo($request, $todo)),
        ]);
    }

    public function update(UpdateTodoRequest $request, int $todo): JsonResponse
    {
        $model = $this->findTodo($request, $todo);
        $wasCompleted = $model->is_completed;

        $model->fill($request->validated());
        $this->syncCompletion($model, $request->has('is_completed'));

        if (! $wasCompleted && $model->is_completed) {
            $this->progress->recordTodoCompleted($this->user($request));
        }

        $model->save();

        return $this->success(
            ['todo' => new TodoResource($model->fresh())],
            'Todo updated successfully.',
        );
    }

    public function destroy(Request $request, int $todo): JsonResponse
    {
        $this->findTodo($request, $todo)->delete();

        return $this->success(message: 'Todo deleted successfully.');
    }

    public function toggle(Request $request, int $todo): JsonResponse
    {
        $model = $this->findTodo($request, $todo);
        $wasCompleted = $model->is_completed;

        $model->is_completed = ! $model->is_completed;
        $model->completed_at = $model->is_completed ? now() : null;
        $model->save();

        if (! $wasCompleted && $model->is_completed) {
            $this->progress->recordTodoCompleted($this->user($request));
        }

        return $this->success(
            ['todo' => new TodoResource($model)],
            'Todo status updated.',
        );
    }

    private function syncCompletion(Todo $todo, bool $explicit): void
    {
        if (! $explicit) {
            return;
        }

        $todo->completed_at = $todo->is_completed ? ($todo->completed_at ?? now()) : null;
    }
}
