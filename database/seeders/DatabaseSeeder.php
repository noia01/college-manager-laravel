<?php

namespace Database\Seeders;

use App\Models\College\Student;
use App\Models\Group;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $groups = [
            ['name' => 'ИС-21', 'course' => 2, 'specialty' => 'Информационные системы'],
            ['name' => 'ПР-31', 'course' => 3, 'specialty' => 'Программирование'],
            ['name' => 'ДЗ-11', 'course' => 1, 'specialty' => 'Дизайн'],
        ];
        foreach ($groups as $data) {
            Group::firstOrCreate(['name' => $data['name']], $data);
        }

        $students = [
            ['group' => 'ИС-21', 'first_name' => 'Анна', 'last_name' => 'Иванова', 'email' => 'anna.ivanova@example.org'],
            ['group' => 'ИС-21', 'first_name' => 'Максим', 'last_name' => 'Петров', 'email' => 'maxim.petrov@example.org'],
            ['group' => 'ПР-31', 'first_name' => 'София', 'last_name' => 'Смирнова', 'email' => 'sofia.smirnova@example.org'],
            ['group' => 'ДЗ-11', 'first_name' => 'Артём', 'last_name' => 'Кузнецов', 'email' => 'artem.kuznetsov@example.org'],
        ];
        foreach ($students as $data) {
            Student::firstOrCreate(['email' => $data['email']], [
                'group_id' => Group::where('name', $data['group'])->value('id'),
                'first_name' => $data['first_name'],
                'last_name' => $data['last_name'],
                'is_active' => true,
            ]);
        }
    }
}
