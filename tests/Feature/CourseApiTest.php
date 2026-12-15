<?php

namespace Tests\Feature;

use App\Models\Course;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CourseApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_index_returns_200_with_course_collection(): void
    {
        $course = Course::create([
            'name' => 'Introduction to Computing',
            'duration' => 8,
            'fee' => 125,
            'difficulty' => 'Easy',
            'is_active' => true,
        ]);

        $this->getJson('/api/courses')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.id', $course->id)
            ->assertJsonPath('data.0.name', 'Introduction to Computing');
    }

    public function test_store_returns_201_and_persists_course(): void
    {
        $this->postJson('/api/courses', [
            'name' => 'Introduction to Computing',
            'description' => 'A beginner friendly course',
            'duration' => 8,
            'fee' => 125,
            'difficulty' => 'Easy',
            'is_active' => true,
        ])
            ->assertCreated()
            ->assertJsonPath('data.name', 'Introduction to Computing')
            ->assertJsonPath('data.difficulty', 'Easy');

        $this->assertDatabaseHas('courses', ['name' => 'Introduction to Computing']);
    }

    public function test_store_returns_422_when_required_fields_are_missing(): void
    {
        $this->postJson('/api/courses', [])
            ->assertUnprocessable()
            ->assertJsonValidationErrors([
                'name',
                'duration',
                'fee',
                'difficulty',
                'is_active',
            ]);

        $this->assertDatabaseCount('courses', 0);
    }

    public function test_store_returns_422_when_difficulty_is_not_allowed(): void
    {
        $this->postJson('/api/courses', [
            'name' => 'Introduction to Computing',
            'duration' => 8,
            'fee' => 125,
            'difficulty' => 'Impossible',
            'is_active' => true,
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['difficulty']);

        $this->assertDatabaseCount('courses', 0);
    }

    public function test_show_returns_200_with_course(): void
    {
        $course = Course::create([
            'name' => 'Introduction to Computing',
            'duration' => 8,
            'fee' => 125,
            'difficulty' => 'Easy',
            'is_active' => true,
        ]);

        $this->getJson("/api/courses/{$course->id}")
            ->assertOk()
            ->assertJsonPath('data.id', $course->id)
            ->assertJsonPath('data.name', 'Introduction to Computing');
    }

    public function test_update_returns_200_and_persists_changes(): void
    {
        $course = Course::create([
            'name' => 'Introduction to Computing',
            'duration' => 8,
            'fee' => 125,
            'difficulty' => 'Easy',
            'is_active' => true,
        ]);

        $this->putJson("/api/courses/{$course->id}", [
            'name' => 'Computing Fundamentals',
            'duration' => 10,
            'fee' => 150,
            'difficulty' => 'Medium',
            'is_active' => true,
        ])
            ->assertOk()
            ->assertJsonPath('data.name', 'Computing Fundamentals');

        $this->assertDatabaseHas('courses', [
            'id' => $course->id,
            'name' => 'Computing Fundamentals',
        ]);
    }

    public function test_destroy_returns_204_and_removes_course(): void
    {
        $course = Course::create([
            'name' => 'Introduction to Computing',
            'duration' => 8,
            'fee' => 125,
            'difficulty' => 'Easy',
            'is_active' => true,
        ]);

        $this->deleteJson("/api/courses/{$course->id}")
            ->assertNoContent();

        $this->assertModelMissing($course);
    }
}
