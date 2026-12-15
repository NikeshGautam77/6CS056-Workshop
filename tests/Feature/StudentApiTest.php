<?php

namespace Tests\Feature;

use App\Models\Student;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_index_returns_200_with_student_collection(): void
    {
        $student = Student::create([
            'name' => 'Avery Student',
            'email' => 'avery@example.com',
            'phone' => '555-0100',
        ]);

        $this->getJson('/api/students')
            ->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.id', $student->id)
            ->assertJsonPath('data.0.name', 'Avery Student');
    }

    public function test_store_returns_201_and_persists_student(): void
    {
        $this->postJson('/api/students', [
            'name' => 'Avery Student',
            'email' => 'avery@example.com',
            'phone' => '555-0100',
            'date_of_birth' => '2000-05-04',
        ])
            ->assertCreated()
            ->assertJsonPath('data.name', 'Avery Student')
            ->assertJsonPath('data.date_of_birth', '2000-05-04');

        $this->assertDatabaseHas('students', ['email' => 'avery@example.com']);
    }

    public function test_store_returns_422_when_email_is_invalid(): void
    {
        $this->postJson('/api/students', [
            'name' => 'Avery Student',
            'email' => 'not-an-email',
            'phone' => '555-0100',
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['email']);

        $this->assertDatabaseCount('students', 0);
    }

    public function test_store_returns_422_when_email_already_exists(): void
    {
        Student::create([
            'name' => 'Existing Student',
            'email' => 'avery@example.com',
            'phone' => '555-0100',
        ]);

        $this->postJson('/api/students', [
            'name' => 'Duplicate Student',
            'email' => 'avery@example.com',
            'phone' => '555-0101',
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['email']);

        $this->assertDatabaseCount('students', 1);
    }

    public function test_show_returns_200_with_student(): void
    {
        $student = Student::create([
            'name' => 'Avery Student',
            'email' => 'avery@example.com',
            'phone' => '555-0100',
        ]);

        $this->getJson("/api/students/{$student->id}")
            ->assertOk()
            ->assertJsonPath('data.id', $student->id)
            ->assertJsonPath('data.email', 'avery@example.com');
    }

    public function test_update_returns_200_and_persists_changes(): void
    {
        $student = Student::create([
            'name' => 'Avery Student',
            'email' => 'avery@example.com',
            'phone' => '555-0100',
        ]);

        $this->putJson("/api/students/{$student->id}", [
            'name' => 'Avery Updated',
            'email' => 'avery@example.com',
            'phone' => '555-0101',
        ])
            ->assertOk()
            ->assertJsonPath('data.name', 'Avery Updated');

        $this->assertDatabaseHas('students', [
            'id' => $student->id,
            'name' => 'Avery Updated',
        ]);
    }

    public function test_destroy_returns_204_and_removes_student(): void
    {
        $student = Student::create([
            'name' => 'Avery Student',
            'email' => 'avery@example.com',
            'phone' => '555-0100',
        ]);

        $this->deleteJson("/api/students/{$student->id}")
            ->assertNoContent();

        $this->assertModelMissing($student);
    }
}
