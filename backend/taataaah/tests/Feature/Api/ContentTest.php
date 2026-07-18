<?php

namespace Tests\Feature\Api;

use App\Models\Avatar;
use App\Models\Exercise;
use App\Models\ExerciseCategory;
use App\Models\ExerciseOption;
use App\Models\LearningModule;
use App\Models\Letter;
use App\Models\LetterGroup;
use App\Models\LetterGroupItem;
use App\Models\Story;
use App\Models\StoryAnswer;
use App\Models\StoryQuestion;
use App\Models\User;
use App\Models\VocabularyWord;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContentTest extends TestCase
{
    use RefreshDatabase;

    private User $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create();
    }

    private function authHeader(): array
    {
        $token = $this->user->createToken('test-token')->plainTextToken;
        return ['Authorization' => 'Bearer ' . $token];
    }

    // ─── Avatars ────────────────────────────────────────────

    public function test_avatars_returns_active_avatars(): void
    {
        Avatar::create(['name' => 'Lion', 'image_url' => 'lion.png', 'sort_order' => 1, 'is_active' => true]);
        Avatar::create(['name' => 'Bear', 'image_url' => 'bear.png', 'sort_order' => 2, 'is_active' => true]);

        $response = $this->withHeaders($this->authHeader())
            ->getJson('/api/avatars');

        $response->assertOk()
            ->assertJsonCount(2)
            ->assertJsonStructure([
                '*' => ['id', 'name', 'image_url', 'is_active'],
            ]);
    }

    public function test_avatars_excludes_inactive(): void
    {
        Avatar::create(['name' => 'Lion', 'image_url' => 'lion.png', 'sort_order' => 1, 'is_active' => true]);
        Avatar::create(['name' => 'Ghost', 'image_url' => 'ghost.png', 'sort_order' => 2, 'is_active' => false]);

        $response = $this->withHeaders($this->authHeader())
            ->getJson('/api/avatars');

        $response->assertOk()
            ->assertJsonCount(1)
            ->assertJsonFragment(['name' => 'Lion']);
    }

    public function test_avatars_returns_401_without_auth(): void
    {
        $this->getJson('/api/avatars')->assertUnauthorized();
    }

    // ─── Learning Modules ───────────────────────────────────

    public function test_learning_modules_returns_active_modules(): void
    {
        LearningModule::create(['name' => 'Alphabet', 'sort_order' => 1, 'is_active' => true]);
        LearningModule::create(['name' => 'Words', 'sort_order' => 2, 'is_active' => true]);

        $response = $this->withHeaders($this->authHeader())
            ->getJson('/api/learning-modules');

        $response->assertOk()
            ->assertJsonCount(2)
            ->assertJsonStructure([
                '*' => ['id', 'name', 'description', 'icon', 'sort_order', 'is_active', 'exercise_categories_count'],
            ]);
    }

    public function test_learning_modules_excludes_inactive(): void
    {
        LearningModule::create(['name' => 'Active', 'sort_order' => 1, 'is_active' => true]);
        LearningModule::create(['name' => 'Inactive', 'sort_order' => 2, 'is_active' => false]);

        $response = $this->withHeaders($this->authHeader())
            ->getJson('/api/learning-modules');

        $response->assertOk()
            ->assertJsonCount(1)
            ->assertJsonFragment(['name' => 'Active']);
    }

    public function test_learning_modules_includes_exercise_categories_count(): void
    {
        $module = LearningModule::create(['name' => 'Alphabet', 'sort_order' => 1, 'is_active' => true]);
        ExerciseCategory::create(['learning_module_id' => $module->id, 'name' => 'Cat A', 'sort_order' => 1, 'is_active' => true]);
        ExerciseCategory::create(['learning_module_id' => $module->id, 'name' => 'Cat B', 'sort_order' => 2, 'is_active' => true]);

        $response = $this->withHeaders($this->authHeader())
            ->getJson('/api/learning-modules');

        $response->assertOk()
            ->assertJsonFragment([
                'name' => 'Alphabet',
                'exercise_categories_count' => 2,
            ]);
    }

    public function test_learning_modules_show_returns_module_with_categories(): void
    {
        $module = LearningModule::create(['name' => 'Alphabet', 'description' => 'Learn letters', 'sort_order' => 1, 'is_active' => true]);
        ExerciseCategory::create(['learning_module_id' => $module->id, 'name' => 'Cat A', 'sort_order' => 1, 'is_active' => true]);

        $response = $this->withHeaders($this->authHeader())
            ->getJson("/api/learning-modules/{$module->id}");

        $response->assertOk()
            ->assertJsonStructure([
                'id', 'name', 'description', 'exercise_categories',
            ])
            ->assertJson([
                'name' => 'Alphabet',
                'exercise_categories' => [['name' => 'Cat A']],
            ]);
    }

    public function test_learning_modules_show_returns_404_for_nonexistent(): void
    {
        $this->withHeaders($this->authHeader())
            ->getJson('/api/learning-modules/9999')
            ->assertNotFound();
    }

    public function test_learning_modules_returns_401_without_auth(): void
    {
        $this->getJson('/api/learning-modules')->assertUnauthorized();
    }

    // ─── Exercise Categories ────────────────────────────────

    public function test_exercise_categories_returns_active_categories(): void
    {
        $module = LearningModule::create(['name' => 'Mod', 'sort_order' => 1, 'is_active' => true]);
        ExerciseCategory::create(['learning_module_id' => $module->id, 'name' => 'Letters', 'sort_order' => 1, 'is_active' => true]);
        ExerciseCategory::create(['learning_module_id' => $module->id, 'name' => 'Words', 'sort_order' => 2, 'is_active' => true]);

        $response = $this->withHeaders($this->authHeader())
            ->getJson('/api/exercise-categories');

        $response->assertOk()
            ->assertJsonCount(2)
            ->assertJsonStructure([
                '*' => ['id', 'name', 'description', 'sort_order', 'exercises_count'],
            ]);
    }

    public function test_exercise_categories_excludes_inactive(): void
    {
        $module = LearningModule::create(['name' => 'Mod', 'sort_order' => 1, 'is_active' => true]);
        ExerciseCategory::create(['learning_module_id' => $module->id, 'name' => 'Active', 'sort_order' => 1, 'is_active' => true]);
        ExerciseCategory::create(['learning_module_id' => $module->id, 'name' => 'Inactive', 'sort_order' => 2, 'is_active' => false]);

        $response = $this->withHeaders($this->authHeader())
            ->getJson('/api/exercise-categories');

        $response->assertOk()
            ->assertJsonCount(1)
            ->assertJsonFragment(['name' => 'Active']);
    }

    public function test_exercise_categories_includes_exercises_count(): void
    {
        $module = LearningModule::create(['name' => 'Mod', 'sort_order' => 1, 'is_active' => true]);
        $category = ExerciseCategory::create(['learning_module_id' => $module->id, 'name' => 'Letters', 'sort_order' => 1, 'is_active' => true]);
        Exercise::create([
            'exercise_category_id' => $category->id,
            'title' => 'Ex1',
            'type' => 'multiple_choice',
            'difficulty' => 'easy',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        $response = $this->withHeaders($this->authHeader())
            ->getJson('/api/exercise-categories');

        $response->assertOk()
            ->assertJsonFragment([
                'name' => 'Letters',
                'exercises_count' => 1,
            ]);
    }

    public function test_exercise_categories_returns_401_without_auth(): void
    {
        $this->getJson('/api/exercise-categories')->assertUnauthorized();
    }

    // ─── Exercises ──────────────────────────────────────────

    private function createExercise(array $overrides = []): Exercise
    {
        $module = LearningModule::create(['name' => 'Mod', 'sort_order' => 1, 'is_active' => true]);
        $category = ExerciseCategory::create([
            'learning_module_id' => $module->id,
            'name' => 'Cat',
            'sort_order' => 1,
            'is_active' => true,
        ]);

        return Exercise::create(array_merge([
            'exercise_category_id' => $category->id,
            'title' => 'Test Exercise',
            'instruction' => 'Choose the correct answer',
            'type' => 'multiple_choice',
            'difficulty' => 'easy',
            'sort_order' => 1,
            'is_active' => true,
        ], $overrides));
    }

    public function test_exercises_returns_active_exercises(): void
    {
        $this->createExercise(['title' => 'Exercise 1']);
        $this->createExercise(['title' => 'Exercise 2']);

        $response = $this->withHeaders($this->authHeader())
            ->getJson('/api/exercises');

        $response->assertOk()
            ->assertJsonStructure([
                'data' => [
                    '*' => ['id', 'title', 'instruction', 'difficulty', 'type', 'content', 'sort_order', 'exercise_category_id'],
                ],
            ])
            ->assertJsonPath('data', fn (array $data) => count($data) === 2);
    }

    public function test_exercises_excludes_inactive(): void
    {
        $this->createExercise(['title' => 'Active', 'is_active' => true]);
        $this->createExercise(['title' => 'Inactive', 'is_active' => false]);

        $response = $this->withHeaders($this->authHeader())
            ->getJson('/api/exercises');

        $response->assertOk();
        $titles = array_column($response->json('data'), 'title');
        $this->assertContains('Active', $titles);
        $this->assertNotContains('Inactive', $titles);
    }

    public function test_exercises_filter_by_difficulty(): void
    {
        $this->createExercise(['title' => 'Easy', 'difficulty' => 'easy']);
        $this->createExercise(['title' => 'Hard', 'difficulty' => 'hard']);

        $response = $this->withHeaders($this->authHeader())
            ->getJson('/api/exercises?difficulty=easy');

        $response->assertOk();
        $this->assertCount(1, $response->json('data'));
        $this->assertEquals('Easy', $response->json('data.0.title'));
    }

    public function test_exercises_filter_by_category_id(): void
    {
        $ex1 = $this->createExercise(['title' => 'In Cat 1']);
        $this->createExercise(['title' => 'In Cat 2']);

        $response = $this->withHeaders($this->authHeader())
            ->getJson("/api/exercises?category_id={$ex1->exercise_category_id}");

        $response->assertOk();
        $this->assertCount(1, $response->json('data'));
    }

    public function test_exercises_filter_by_type(): void
    {
        $this->createExercise(['title' => 'MC', 'type' => 'multiple_choice']);
        $this->createExercise(['title' => 'TF', 'type' => 'true_false']);

        $response = $this->withHeaders($this->authHeader())
            ->getJson('/api/exercises?type=true_false');

        $response->assertOk();
        $this->assertCount(1, $response->json('data'));
        $this->assertEquals('TF', $response->json('data.0.title'));
    }

    public function test_exercises_show_returns_exercise_with_options(): void
    {
        $exercise = $this->createExercise();
        $opt1 = ExerciseOption::create(['exercise_id' => $exercise->id, 'text' => 'Option A', 'is_correct' => true, 'sort_order' => 1]);
        $opt2 = ExerciseOption::create(['exercise_id' => $exercise->id, 'text' => 'Option B', 'is_correct' => false, 'sort_order' => 2]);

        $response = $this->withHeaders($this->authHeader())
            ->getJson("/api/exercises/{$exercise->id}");

        $response->assertOk()
            ->assertJsonStructure([
                'id', 'title', 'options',
            ])
            ->assertJsonCount(2, 'options');
    }

    public function test_exercises_show_returns_404_for_nonexistent(): void
    {
        $this->withHeaders($this->authHeader())
            ->getJson('/api/exercises/9999')
            ->assertNotFound();
    }

    public function test_exercises_returns_401_without_auth(): void
    {
        $this->getJson('/api/exercises')->assertUnauthorized();
    }

    // ─── Letters ────────────────────────────────────────────

    public function test_letters_returns_active_letters(): void
    {
        Letter::create(['character' => 'أ', 'name' => 'Alif', 'transliteration' => 'a', 'sort_order' => 1, 'is_active' => true]);
        Letter::create(['character' => 'ب', 'name' => 'Ba', 'transliteration' => 'b', 'sort_order' => 2, 'is_active' => true]);

        $response = $this->withHeaders($this->authHeader())
            ->getJson('/api/letters');

        $response->assertOk()
            ->assertJsonCount(2)
            ->assertJsonStructure([
                '*' => ['id', 'name', 'character', 'transliteration', 'audio_url', 'image_url', 'sort_order'],
            ]);
    }

    public function test_letters_excludes_inactive(): void
    {
        Letter::create(['character' => 'أ', 'name' => 'Alif', 'sort_order' => 1, 'is_active' => true]);
        Letter::create(['character' => 'ب', 'name' => 'Ba', 'sort_order' => 2, 'is_active' => false]);

        $response = $this->withHeaders($this->authHeader())
            ->getJson('/api/letters');

        $response->assertOk()
            ->assertJsonCount(1)
            ->assertJsonFragment(['name' => 'Alif']);
    }

    public function test_letters_returns_401_without_auth(): void
    {
        $this->getJson('/api/letters')->assertUnauthorized();
    }

    // ─── Letter Groups ──────────────────────────────────────

    public function test_letter_groups_returns_active_groups(): void
    {
        $letter1 = Letter::create(['character' => 'أ', 'name' => 'Alif', 'sort_order' => 1, 'is_active' => true]);
        $group = LetterGroup::create(['name' => 'Sun Letters', 'sort_order' => 1, 'is_active' => true]);
        LetterGroupItem::create(['letter_group_id' => $group->id, 'letter_id' => $letter1->id, 'sort_order' => 1]);

        $response = $this->withHeaders($this->authHeader())
            ->getJson('/api/letter-groups');

        $response->assertOk()
            ->assertJsonCount(1)
            ->assertJsonStructure([
                '*' => ['id', 'name', 'description', 'sort_order', 'letters'],
            ]);
    }

    public function test_letter_groups_excludes_inactive(): void
    {
        LetterGroup::create(['name' => 'Active', 'sort_order' => 1, 'is_active' => true]);
        LetterGroup::create(['name' => 'Inactive', 'sort_order' => 2, 'is_active' => false]);

        $response = $this->withHeaders($this->authHeader())
            ->getJson('/api/letter-groups');

        $response->assertOk()
            ->assertJsonCount(1)
            ->assertJsonFragment(['name' => 'Active']);
    }

    public function test_letter_groups_includes_letters(): void
    {
        $letter = Letter::create(['character' => 'أ', 'name' => 'Alif', 'sort_order' => 1, 'is_active' => true]);
        $group = LetterGroup::create(['name' => 'Group', 'sort_order' => 1, 'is_active' => true]);
        LetterGroupItem::create(['letter_group_id' => $group->id, 'letter_id' => $letter->id, 'sort_order' => 1]);

        $response = $this->withHeaders($this->authHeader())
            ->getJson('/api/letter-groups');

        $response->assertOk()
            ->assertJsonCount(1, '0.letters');
    }

    public function test_letter_groups_returns_401_without_auth(): void
    {
        $this->getJson('/api/letter-groups')->assertUnauthorized();
    }

    // ─── Vocabulary Words ───────────────────────────────────

    public function test_vocabulary_words_returns_active_words(): void
    {
        $letter = Letter::create(['character' => 'ب', 'name' => 'Ba', 'sort_order' => 1, 'is_active' => true]);
        VocabularyWord::create(['letter_id' => $letter->id, 'word' => 'كتاب', 'translation' => 'book', 'difficulty' => 'easy', 'sort_order' => 1, 'is_active' => true]);
        VocabularyWord::create(['letter_id' => $letter->id, 'word' => 'قلم', 'translation' => 'pen', 'difficulty' => 'easy', 'sort_order' => 2, 'is_active' => true]);

        $response = $this->withHeaders($this->authHeader())
            ->getJson('/api/vocabulary-words');

        $response->assertOk()
            ->assertJsonStructure([
                'data' => [
                    '*' => ['id', 'word', 'translation', 'audio_url', 'image_url', 'difficulty', 'letter_id'],
                ],
            ])
            ->assertJsonPath('data', fn (array $data) => count($data) === 2);
    }

    public function test_vocabulary_words_excludes_inactive(): void
    {
        $letter = Letter::create(['character' => 'ب', 'name' => 'Ba', 'sort_order' => 1, 'is_active' => true]);
        VocabularyWord::create(['letter_id' => $letter->id, 'word' => 'Active', 'translation' => 'act', 'difficulty' => 'easy', 'sort_order' => 1, 'is_active' => true]);
        VocabularyWord::create(['letter_id' => $letter->id, 'word' => 'Inactive', 'translation' => 'inact', 'difficulty' => 'easy', 'sort_order' => 2, 'is_active' => false]);

        $response = $this->withHeaders($this->authHeader())
            ->getJson('/api/vocabulary-words');

        $response->assertOk();
        $words = array_column($response->json('data'), 'word');
        $this->assertContains('Active', $words);
        $this->assertNotContains('Inactive', $words);
    }

    public function test_vocabulary_words_filter_by_letter_id(): void
    {
        $letter1 = Letter::create(['character' => 'ب', 'name' => 'Ba', 'sort_order' => 1, 'is_active' => true]);
        $letter2 = Letter::create(['character' => 'ت', 'name' => 'Ta', 'sort_order' => 2, 'is_active' => true]);
        VocabularyWord::create(['letter_id' => $letter1->id, 'word' => 'W1', 'translation' => 'T1', 'difficulty' => 'easy', 'sort_order' => 1, 'is_active' => true]);
        VocabularyWord::create(['letter_id' => $letter2->id, 'word' => 'W2', 'translation' => 'T2', 'difficulty' => 'easy', 'sort_order' => 2, 'is_active' => true]);

        $response = $this->withHeaders($this->authHeader())
            ->getJson("/api/vocabulary-words?letter_id={$letter1->id}");

        $response->assertOk();
        $this->assertCount(1, $response->json('data'));
    }

    public function test_vocabulary_words_filter_by_difficulty(): void
    {
        $letter = Letter::create(['character' => 'ب', 'name' => 'Ba', 'sort_order' => 1, 'is_active' => true]);
        VocabularyWord::create(['letter_id' => $letter->id, 'word' => 'Easy', 'translation' => 'E', 'difficulty' => 'easy', 'sort_order' => 1, 'is_active' => true]);
        VocabularyWord::create(['letter_id' => $letter->id, 'word' => 'Hard', 'translation' => 'H', 'difficulty' => 'hard', 'sort_order' => 2, 'is_active' => true]);

        $response = $this->withHeaders($this->authHeader())
            ->getJson('/api/vocabulary-words?difficulty=hard');

        $response->assertOk();
        $this->assertCount(1, $response->json('data'));
        $this->assertEquals('Hard', $response->json('data.0.word'));
    }

    public function test_vocabulary_words_returns_401_without_auth(): void
    {
        $this->getJson('/api/vocabulary-words')->assertUnauthorized();
    }

    // ─── Stories ────────────────────────────────────────────

    public function test_stories_returns_active_stories(): void
    {
        Story::create(['title' => 'Story 1', 'content' => 'Once upon a time', 'difficulty' => 'easy', 'sort_order' => 1, 'is_active' => true]);
        Story::create(['title' => 'Story 2', 'content' => 'Another tale', 'difficulty' => 'medium', 'sort_order' => 2, 'is_active' => true]);

        $response = $this->withHeaders($this->authHeader())
            ->getJson('/api/stories');

        $response->assertOk()
            ->assertJsonStructure([
                'data' => [
                    '*' => ['id', 'title', 'content', 'image_url', 'audio_url', 'difficulty', 'reading_level', 'sort_order', 'questions_count'],
                ],
            ])
            ->assertJsonPath('data', fn (array $data) => count($data) === 2);
    }

    public function test_stories_excludes_inactive(): void
    {
        Story::create(['title' => 'Active', 'content' => 'A', 'difficulty' => 'easy', 'sort_order' => 1, 'is_active' => true]);
        Story::create(['title' => 'Inactive', 'content' => 'I', 'difficulty' => 'easy', 'sort_order' => 2, 'is_active' => false]);

        $response = $this->withHeaders($this->authHeader())
            ->getJson('/api/stories');

        $response->assertOk();
        $titles = array_column($response->json('data'), 'title');
        $this->assertContains('Active', $titles);
        $this->assertNotContains('Inactive', $titles);
    }

    public function test_stories_filter_by_difficulty(): void
    {
        Story::create(['title' => 'Easy', 'content' => 'E', 'difficulty' => 'easy', 'sort_order' => 1, 'is_active' => true]);
        Story::create(['title' => 'Hard', 'content' => 'H', 'difficulty' => 'hard', 'sort_order' => 2, 'is_active' => true]);

        $response = $this->withHeaders($this->authHeader())
            ->getJson('/api/stories?difficulty=hard');

        $response->assertOk();
        $this->assertCount(1, $response->json('data'));
        $this->assertEquals('Hard', $response->json('data.0.title'));
    }

    public function test_stories_filter_by_reading_level(): void
    {
        Story::create(['title' => 'Level 1', 'content' => 'L1', 'difficulty' => 'easy', 'reading_level' => 1, 'sort_order' => 1, 'is_active' => true]);
        Story::create(['title' => 'Level 3', 'content' => 'L3', 'difficulty' => 'medium', 'reading_level' => 3, 'sort_order' => 2, 'is_active' => true]);

        $response = $this->withHeaders($this->authHeader())
            ->getJson('/api/stories?reading_level=3');

        $response->assertOk();
        $this->assertCount(1, $response->json('data'));
        $this->assertEquals('Level 3', $response->json('data.0.title'));
    }

    public function test_stories_includes_questions_count(): void
    {
        $story = Story::create(['title' => 'Story', 'content' => 'C', 'difficulty' => 'easy', 'sort_order' => 1, 'is_active' => true]);
        StoryQuestion::create(['story_id' => $story->id, 'question' => 'Q1', 'sort_order' => 1]);
        StoryQuestion::create(['story_id' => $story->id, 'question' => 'Q2', 'sort_order' => 2]);

        $response = $this->withHeaders($this->authHeader())
            ->getJson('/api/stories');

        $response->assertOk()
            ->assertJsonFragment([
                'title' => 'Story',
                'questions_count' => 2,
            ]);
    }

    public function test_stories_show_returns_story_with_questions_and_answers(): void
    {
        $story = Story::create(['title' => 'My Story', 'content' => 'Full content here', 'difficulty' => 'easy', 'sort_order' => 1, 'is_active' => true]);
        $question = StoryQuestion::create(['story_id' => $story->id, 'question' => 'What happened?', 'sort_order' => 1]);
        StoryAnswer::create(['story_question_id' => $question->id, 'text' => 'Nothing', 'is_correct' => false, 'sort_order' => 1]);
        StoryAnswer::create(['story_question_id' => $question->id, 'text' => 'Everything', 'is_correct' => true, 'sort_order' => 2]);

        $response = $this->withHeaders($this->authHeader())
            ->getJson("/api/stories/{$story->id}");

        $response->assertOk()
            ->assertJsonStructure([
                'id', 'title', 'content', 'questions',
            ])
            ->assertJson([
                'title' => 'My Story',
                'content' => 'Full content here',
            ])
            ->assertJsonCount(1, 'questions')
            ->assertJsonCount(2, 'questions.0.answers');
    }

    public function test_stories_show_returns_404_for_nonexistent(): void
    {
        $this->withHeaders($this->authHeader())
            ->getJson('/api/stories/9999')
            ->assertNotFound();
    }

    public function test_stories_content_truncated_in_index(): void
    {
        $longContent = str_repeat('a', 300);
        Story::create(['title' => 'Long', 'content' => $longContent, 'difficulty' => 'easy', 'sort_order' => 1, 'is_active' => true]);

        $response = $this->withHeaders($this->authHeader())
            ->getJson('/api/stories');

        $response->assertOk();
        $content = $response->json('data.0.content');
        $this->assertLessThanOrEqual(200, mb_strlen($content));
    }

    public function test_stories_returns_401_without_auth(): void
    {
        $this->getJson('/api/stories')->assertUnauthorized();
    }

    // ─── All endpoints require auth ─────────────────────────

    public function test_story_show_returns_401_without_auth(): void
    {
        $story = Story::create(['title' => 'T', 'content' => 'C', 'difficulty' => 'easy', 'sort_order' => 1, 'is_active' => true]);
        $this->getJson("/api/stories/{$story->id}")->assertUnauthorized();
    }

    public function test_exercise_show_returns_401_without_auth(): void
    {
        $exercise = $this->createExercise();
        $this->getJson("/api/exercises/{$exercise->id}")->assertUnauthorized();
    }
}
