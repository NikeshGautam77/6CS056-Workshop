<?php

namespace Tests\Feature;

use App\Models\Course;
use App\Models\Student;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RecordCrudTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->actingAs(User::factory()->create());
    }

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

        // The index page only returns the view; students load through Fetch.
        $this->get('/students')
            ->assertOk()
            ->assertSee('id="student-table-body"', false);

        $this->get('/students/create')
            ->assertOk()
            ->assertSee('Create Student');

        $this->get("/students/{$student->id}")
            ->assertOk()
            ->assertSee('Avery Student');

        $this->get("/students/{$student->id}/edit")
            ->assertOk()
            ->assertSee('Edit Student');
    }

    public function test_student_data_endpoint_searches_and_paginates(): void
    {
        foreach (range(1, 12) as $index) {
            Student::create([
                'name' => "Student {$index}",
                'email' => "student{$index}@example.com",
                'phone' => '555-01'.str_pad((string) $index, 2, '0', STR_PAD_LEFT),
            ]);
        }

        Student::create([
            'name' => 'John Searchable',
            'email' => 'john.searchable@example.com',
            'phone' => '555-0199',
        ]);

        // Page 1 holds the first 10 students of 13 total.
        $this->getJson('/students/data?page=1')
            ->assertOk()
            ->assertJsonCount(10, 'students')
            ->assertJsonPath('current_page', 1)
            ->assertJsonPath('last_page', 2);

        // Page 2 holds the remaining 3 students.
        $this->getJson('/students/data?page=2')
            ->assertOk()
            ->assertJsonCount(3, 'students')
            ->assertJsonPath('current_page', 2)
            ->assertJsonPath('last_page', 2);

        // Searching only returns matching students.
        $this->getJson('/students/data?search=John')
            ->assertOk()
            ->assertJsonCount(1, 'students')
            ->assertJsonPath('current_page', 1)
            ->assertJsonPath('last_page', 1);

        // A search without matches returns an empty result set.
        $this->getJson('/students/data?search=does-not-exist')
            ->assertOk()
            ->assertJsonCount(0, 'students')
            ->assertJsonPath('last_page', 1);
    }

    public function test_course_search_returns_only_matching_courses_owned_by_the_user(): void
    {
        auth()->user()->courses()->create([
            'name' => 'Laravel Fundamentals',
            'duration' => 8,
            'fee' => 4500,
            'difficulty' => 'Medium',
            'is_active' => 1,
        ]);

        auth()->user()->courses()->create([
            'name' => 'React Basics',
            'duration' => 6,
            'fee' => 3500,
            'difficulty' => 'Easy',
            'is_active' => 1,
        ]);

        User::factory()->create()->courses()->create([
            'name' => 'Laravel Advanced',
            'duration' => 10,
            'fee' => 6000,
            'difficulty' => 'Hard',
            'is_active' => 1,
        ]);

        // The user only receives their own matching courses.
        $this->getJson('/courses/search?search=laravel')
            ->assertOk()
            ->assertJsonCount(1)
            ->assertJsonPath('0.name', 'Laravel Fundamentals');

        // Admin users can search every course.
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)
            ->getJson('/courses/search?search=laravel')
            ->assertOk()
            ->assertJsonCount(2);

        // A search without matches returns an empty array.
        $this->getJson('/courses/search?search=does-not-exist')
            ->assertOk()
            ->assertJsonCount(0);
    }

    public function test_course_can_be_created_updated_and_deleted(): void
    {
        $this->post('/courses', [
            'name' => 'Introduction to Computing',
            'duration' => 4,
            'fee' => '125.00',
            'difficulty' => 'Easy',
            'is_active' => 1,
        ])->assertRedirect('/courses');

        $course = Course::where('name', 'Introduction to Computing')->firstOrFail();
        $this->assertDatabaseHas('courses', ['id' => $course->id]);
        $this->assertSame(auth()->id(), $course->user_id);

        $this->put("/courses/{$course->id}", [
            'name' => 'Computing Fundamentals',
            'duration' => 6,
            'fee' => '150.00',
            'difficulty' => 'Medium',
            'is_active' => 1,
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
        $course = auth()->user()->courses()->create([
            'name' => 'Introduction to Computing',
            'duration' => 4,
            'fee' => 125,
            'difficulty' => 'Easy',
            'is_active' => 1,
        ]);

        $this->get('/courses')
            ->assertOk()
            ->assertSee('Introduction to Computing');

        $this->get('/courses/create')
            ->assertOk()
            ->assertSee('Create Course');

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

    public function test_course_validation_rejects_invalid_fees_and_missing_fields(): void
    {
        $this->post('/courses', [
            'name' => 'Introduction to Computing',
            'duration' => 4,
            'fee' => '-1',
            'difficulty' => 'Easy',
            'is_active' => 1,
        ])->assertSessionHasErrors('fee');

        $this->post('/courses', [
            'fee' => 100,
        ])->assertSessionHasErrors(['name', 'duration', 'difficulty']);

        $this->assertDatabaseCount('courses', 0);
    }
}
