<?php

namespace App\Http\Controllers\student;

use App\Http\Controllers\Controller;
use App\Http\Requests\student\StoreStudentRequest;
use App\Models\College\Student;
use App\Models\Group;
use App\Services\StudentService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class StudentController extends Controller
{
    public function __construct(private readonly StudentService $students) {}

    public function index(Request $request): View
    {
        $query = Student::query()->with('group');
        if ($request->filled('search')) {
            $search = trim($request->string('search')->toString());
            $query->where(fn ($q) => $q->where('last_name', 'like', "%{$search}%")
                ->orWhere('first_name', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%"));
        }
        if ($request->filled('group_id')) {
            $query->where('group_id', $request->integer('group_id'));
        }

        return view('students.index', [
            'students' => $query->orderBy('last_name')->paginate(10)->withQueryString(),
            'groups' => Group::orderBy('name')->get(),
        ]);
    }

    public function create(): View
    {
        return view('students.form', ['student' => new Student(), 'groups' => Group::orderBy('name')->get()]);
    }

    public function store(StoreStudentRequest $request): RedirectResponse
    {
        $this->students->createStudent($request->validated());
        return redirect()->route('students.index')->with('status', 'Студент добавлен.');
    }

    public function edit(Student $student): View
    {
        return view('students.form', ['student' => $student, 'groups' => Group::orderBy('name')->get()]);
    }

    public function update(StoreStudentRequest $request, Student $student): RedirectResponse
    {
        $student->update($request->validated());
        return redirect()->route('students.index')->with('status', 'Данные студента обновлены.');
    }

    public function destroy(Student $student): RedirectResponse
    {
        $student->delete();
        return redirect()->route('students.index')->with('status', 'Студент удалён.');
    }
}
