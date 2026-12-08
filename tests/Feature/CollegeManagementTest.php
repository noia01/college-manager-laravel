<?php

namespace Tests\Feature;

use App\Models\College\Student;
use App\Models\Group;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CollegeManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_group_api_validates_and_creates_a_group(): void
    {
        $this->postJson('/api/groups', ['name' => 'ИС-21', 'course' => 2, 'specialty' => 'Информационные системы'])
            ->assertCreated()->assertJsonPath('name', 'ИС-21');

        $this->postJson('/api/groups', ['name' => 'ИС-21', 'course' => 2, 'specialty' => 'Информационные системы'])
            ->assertUnprocessable()->assertJsonValidationErrors('name');
    }

    public function test_student_can_be_created_updated_and_deleted(): void
    {
        $group = Group::create(['name' => 'ПР-31', 'course' => 3, 'specialty' => 'Программирование']);
        $data = [
            'group_id' => $group->id,
            'first_name' => 'Анна',
            'last_name' => 'Иванова',
            'email' => 'anna@example.org',
            'is_active' => 1,
        ];

        $this->post('/students', $data)->assertRedirect('/students');
        $student = Student::firstOrFail();
        $this->get('/students?search=Иванова')->assertOk()->assertSee('Иванова');

        $this->put("/students/{$student->id}", array_merge($data, ['first_name' => 'Мария']))
            ->assertRedirect('/students');
        $this->assertSame('Мария', $student->fresh()->first_name);

        $this->delete("/students/{$student->id}")->assertRedirect('/students');
        $this->assertSoftDeleted($student);
    }

    public function test_group_with_students_cannot_be_deleted(): void
    {
        $group = Group::create(['name' => 'ДЗ-11', 'course' => 1, 'specialty' => 'Дизайн']);
        Student::create(['group_id' => $group->id, 'first_name' => 'Иван', 'last_name' => 'Петров', 'email' => 'ivan@example.org', 'is_active' => true]);

        $this->delete("/groups/{$group->id}")->assertSessionHasErrors('group');
        $this->assertDatabaseHas('groups', ['id' => $group->id]);
    }
}
