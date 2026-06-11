<?php

namespace Database\Seeders;

use App\Enums\FlashcardReviewResult;
use App\Enums\PomodoroSessionStatus;
use App\Enums\PomodoroSessionType;
use App\Enums\TodoPriority;
use App\Models\Flashcard;
use App\Models\FlashcardDeck;
use App\Models\FlashcardReviewLog;
use App\Models\FlashcardStudySession;
use App\Models\MindMap;
use App\Models\PomodoroSession;
use App\Models\Todo;
use App\Models\User;
use App\Models\UserDailyStat;
use App\Services\UserSetupService;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class StudyHelpersSeeder extends Seeder
{
    public function run(): void
    {
        $user = User::query()->updateOrCreate(
            ['email' => 'demo@studyhelpers.app'],
            [
                'name' => 'Demo Student',
                'password' => Hash::make('password'),
            ],
        );

        if (! $user->pomodoroSetting) {
            app(UserSetupService::class)->initialize($user);
        }

        $todos = [
            ['title' => 'Finish Laravel API chapter', 'priority' => TodoPriority::High, 'due_at' => now()->addDays(2)],
            ['title' => 'Review flashcards', 'priority' => TodoPriority::Medium, 'due_at' => now()->addDay()],
            ['title' => 'Plan weekly study goals', 'priority' => TodoPriority::Low, 'is_completed' => true, 'completed_at' => now()->subDay()],
        ];

        foreach ($todos as $todo) {
            Todo::query()->updateOrCreate(
                ['user_id' => $user->id, 'title' => $todo['title']],
                [
                    'description' => 'Seeded demo task for React frontend development.',
                    'priority' => $todo['priority'],
                    'due_at' => $todo['due_at'] ?? null,
                    'is_completed' => $todo['is_completed'] ?? false,
                    'completed_at' => $todo['completed_at'] ?? null,
                ],
            );
        }

        $deck = FlashcardDeck::query()->updateOrCreate(
            ['user_id' => $user->id, 'title' => 'Laravel Fundamentals'],
            [
                'description' => 'Core concepts for the Study Helpers demo.',
                'color' => '#3b82f6',
            ],
        );

        $cards = [
            ['front' => 'What is Laravel?', 'back' => 'A PHP web application framework.'],
            ['front' => 'What is Eloquent?', 'back' => 'Laravel\'s ORM for database models.'],
            ['front' => 'What is Sanctum?', 'back' => 'Laravel package for API token authentication.'],
            ['front' => 'What is a Form Request?', 'back' => 'A class dedicated to validation and authorization.'],
        ];

        foreach ($cards as $index => $card) {
            Flashcard::query()->updateOrCreate(
                ['flashcard_deck_id' => $deck->id, 'front' => $card['front']],
                ['back' => $card['back'], 'sort_order' => $index + 1],
            );
        }

        $studySession = FlashcardStudySession::query()->updateOrCreate(
            [
                'user_id' => $user->id,
                'flashcard_deck_id' => $deck->id,
                'started_at' => now()->subHours(2),
            ],
            [
                'mode' => 'quiz',
                'cards_total' => count($cards),
                'cards_correct' => 3,
                'completed_at' => now()->subHours(2)->addMinutes(20),
            ],
        );

        $firstCard = $deck->flashcards()->first();
        if ($firstCard) {
            FlashcardReviewLog::query()->updateOrCreate(
                [
                    'flashcard_study_session_id' => $studySession->id,
                    'flashcard_id' => $firstCard->id,
                ],
                [
                    'result' => FlashcardReviewResult::Correct,
                    'reviewed_at' => now()->subHours(2),
                ],
            );
        }

        MindMap::query()->updateOrCreate(
            ['user_id' => $user->id, 'title' => 'Study Helpers Architecture'],
            [
                'description' => 'High-level map of the API modules.',
                'is_favorite' => true,
                'graph_data' => [
                    'nodes' => [
                        ['id' => 'auth', 'label' => 'Auth (Sanctum)', 'x' => 80, 'y' => 60],
                        ['id' => 'todos', 'label' => 'Todos', 'x' => 280, 'y' => 40],
                        ['id' => 'pomodoro', 'label' => 'Pomodoro', 'x' => 280, 'y' => 160],
                        ['id' => 'flashcards', 'label' => 'Flashcards', 'x' => 480, 'y' => 60],
                        ['id' => 'mindmaps', 'label' => 'Mind Maps', 'x' => 480, 'y' => 160],
                    ],
                    'edges' => [
                        ['id' => 'e1', 'source' => 'auth', 'target' => 'todos'],
                        ['id' => 'e2', 'source' => 'auth', 'target' => 'pomodoro'],
                        ['id' => 'e3', 'source' => 'auth', 'target' => 'flashcards'],
                        ['id' => 'e4', 'source' => 'auth', 'target' => 'mindmaps'],
                    ],
                ],
                'viewport' => ['x' => 0, 'y' => 0, 'zoom' => 1],
            ],
        );

        PomodoroSession::query()->updateOrCreate(
            [
                'user_id' => $user->id,
                'started_at' => now()->subHours(3),
                'session_type' => PomodoroSessionType::Focus,
            ],
            [
                'planned_duration_seconds' => 1500,
                'actual_duration_seconds' => 1500,
                'status' => PomodoroSessionStatus::Completed,
                'ended_at' => now()->subHours(3)->addMinutes(25),
            ],
        );

        for ($i = 0; $i < 7; $i++) {
            $date = Carbon::today()->subDays(6 - $i);

            UserDailyStat::query()->updateOrCreate(
                ['user_id' => $user->id, 'activity_date' => $date],
                [
                    'focus_seconds' => 1200 + ($i * 300),
                    'pomodoro_sessions_completed' => 1 + ($i % 3),
                    'todos_completed' => $i % 2,
                    'flashcards_reviewed' => 5 + $i,
                ],
            );
        }

        $user->streak()->update([
            'current_streak_days' => 3,
            'longest_streak_days' => 5,
            'last_activity_date' => Carbon::today(),
        ]);
    }
}
