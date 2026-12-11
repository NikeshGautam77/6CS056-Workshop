<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Student;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RecordCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_student_can_be_created_updated_and_deleted(): void
    {
        $this->post('/students', [
            'name' => 'Avery Student',
            'email' => 'avery@example.com',
            'phone' => '555-0100',
        ])->assertRedirect('/students');

        $student = Student::where('email', 'avery@example.com')->firstOrFail();
        $this->assertDatabaseHas('students', ['id' => $student->id]);

        $this->put("/students/{$student->id}", [
            'name' => 'Avery Updated',
            'email' => 'avery@example.com',
            'phone' => '555-0101',
        ])->assertRedirect("/students/{$student->id}");

        $this->assertDatabaseHas('students', [
            'id' => $student->id,
            'name' => 'Avery Updated',
        ]);

        $this->delete("/students/{$student->id}")
            ->assertRedirect('/students');

        $this->assertDatabaseMissing('students', ['id' => $student->id]);
    }

    public function test_student_pages_render_after_routes_move_to_the_controller(): void
    {
        $student = Student::create([
            'name' => 'Avery Student',
            'email' => 'avery@example.com',
            'phone' => '555-0100',
        ]);

        $this->get('/students')
            ->assertOk()
            ->assertSee('Avery Student');

        $this->get('/students/create')
            ->assertOk()
            ->assertSee('Add Student');

        $this->get("/students/{$student->id}")
            ->assertOk()
            ->assertSee('Avery Student');

        $this->get("/students/{$student->id}/edit")
            ->assertOk()
            ->assertSee('Edit Student');
    }

    public function test_course_can_be_created_updated_and_deleted(): void
    {
        $this->post('/courses', [
            'name' => 'Introduction to Computing',
            'code' => 'CS101',
            'fee' => '125.00',
        ])->assertRedirect('/courses');

        $course = Course::where('code', 'CS101')->firstOrFail();
        $this->assertDatabaseHas('courses', ['id' => $course->id]);

        $this->put("/courses/{$course->id}", [
            'name' => 'Computing Fundamentals',
            'code' => 'CS101',
            'fee' => '150.00',
        ])->assertRedirect("/courses/{$course->id}");

        $this->assertDatabaseHas('courses', [
            'id' => $course->id,
            'name' => 'Computing Fundamentals',
        ]);

        $this->delete("/courses/{$course->id}")
            ->assertRedirect('/courses');

        $this->assertDatabaseMissing('courses', ['id' => $course->id]);
    }

    public function test_course_pages_remain_available_after_student_routes_move_to_the_controller(): void
    {
        $course = Course::create([
            'name' => 'Introduction to Computing',
            'code' => 'CS101',
            'fee' => 125,
        ]);

        $this->get('/courses')
            ->assertOk()
            ->assertSee('Introduction to Computing');

        $this->get('/courses/create')
            ->assertOk()
            ->assertSee('Add Course');

        $this->get("/courses/{$course->id}")
            ->assertOk()
            ->assertSee('Introduction to Computing');

        $this->get("/courses/{$course->id}/edit")
            ->assertOk()
            ->assertSee('Edit Course');
    }

    public function test_student_validation_rejects_invalid_and_duplicate_emails(): void
    {
        $this->post('/students', [
            'name' => 'Avery Student',
            'email' => 'not-an-email',
            'phone' => '555-0100',
        ])->assertSessionHasErrors('email');

        Student::create([
            'name' => 'Existing Student',
            'email' => 'avery@example.com',
            'phone' => '555-0100',
        ]);

        $this->post('/students', [
            'name' => 'Duplicate Student',
            'email' => 'avery@example.com',
            'phone' => '555-0101',
        ])->assertSessionHasErrors('email');

        $this->assertDatabaseCount('students', 1);
    }

    public function test_course_validation_rejects_invalid_fees_and_duplicate_codes(): void
    {
        $this->post('/courses', [
            'name' => 'Introduction to Computing',
            'code' => 'CS101',
            'fee' => '-1',
        ])->assertSessionHasErrors('fee');

        Course::create([
            'name' => 'Existing Course',
            'code' => 'CS101',
            'fee' => 100,
        ]);

        $this->post('/courses', [
            'name' => 'Duplicate Course',
            'code' => 'CS101',
            'fee' => 100,
        ])->assertSessionHasErrors('code');

        $this->assertDatabaseCount('courses', 1);
    }
}
