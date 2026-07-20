<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\AvatarController;
use App\Http\Controllers\Api\ChildController;
use App\Http\Controllers\Api\ChildExerciseAttemptController;
use App\Http\Controllers\Api\ChildSessionController;
use App\Http\Controllers\Api\ChildSkillStatController;
use App\Http\Controllers\Api\ChildStoryAttemptController;
use App\Http\Controllers\Api\DailyMissionController;
use App\Http\Controllers\Api\ExerciseCategoryController;
use App\Http\Controllers\Api\ExerciseController;
use App\Http\Controllers\Api\LearningModuleController;
use App\Http\Controllers\Api\LetterController;
use App\Http\Controllers\Api\LetterGroupController;
use App\Http\Controllers\Api\StoryController;
use App\Http\Controllers\Api\VocabularyWordController;
use Illuminate\Support\Facades\Route;

// Health check
Route::get('/ping', fn () => response()->json([
    'pong' => true,
    'message' => 'taataaah API is running',
    'status' => 'ok',
    'timestamp' => now()->toISOString(),
]));

// Public auth routes
Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

// Authenticated routes
Route::middleware('auth:sanctum')->group(function () {

    // Auth
    Route::post('/logout', [AuthController::class, 'logout']);
    Route::get('/me', [AuthController::class, 'me']);

    // Children CRUD (parent manages their children)
    Route::apiResource('children', ChildController::class);

    // Child sub-resources
    Route::get('children/{child}/skill-stats', [ChildSkillStatController::class, 'index']);
    Route::get('children/{child}/sessions', [ChildSessionController::class, 'index']);
    Route::post('children/{child}/sessions', [ChildSessionController::class, 'store']);
    Route::post('children/{child}/exercise-attempts', [ChildExerciseAttemptController::class, 'store']);
    Route::get('children/{child}/story-attempts', [ChildStoryAttemptController::class, 'index']);
    Route::post('children/{child}/story-attempts', [ChildStoryAttemptController::class, 'store']);

    // Daily missions
    Route::get('children/{child}/missions', [DailyMissionController::class, 'index']);
    Route::get('children/{child}/missions/today', [DailyMissionController::class, 'today']);
    Route::post('missions/{mission}/complete', [DailyMissionController::class, 'complete']);

    // Content browsing (read-only)
    Route::get('avatars', [AvatarController::class, 'index']);
    Route::get('learning-modules', [LearningModuleController::class, 'index']);
    Route::get('learning-modules/{module}', [LearningModuleController::class, 'show']);
    Route::get('exercise-categories', [ExerciseCategoryController::class, 'index']);
    Route::get('exercises', [ExerciseController::class, 'index']);
    Route::get('exercises/{exercise}', [ExerciseController::class, 'show']);
    Route::get('letters', [LetterController::class, 'index']);
    Route::get('letter-groups', [LetterGroupController::class, 'index']);
    Route::get('vocabulary-words', [VocabularyWordController::class, 'index']);
    Route::get('stories', [StoryController::class, 'index']);
    Route::get('stories/{story}', [StoryController::class, 'show']);
});