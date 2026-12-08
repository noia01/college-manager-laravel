<?php

namespace App\Http\Controllers;

use App\Http\Requests\Group\StoreRequest;
use App\Models\Group;
use App\Services\GroupService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class GroupController extends Controller
{
    public function __construct(private readonly GroupService $groups) {}

    public function index(): View
    {
        return view('groups.index', ['groups' => Group::withCount('students')->orderBy('name')->paginate(10)]);
    }

    public function create(): View
    {
        return view('groups.form', ['group' => new Group()]);
    }

    public function store(StoreRequest $request): RedirectResponse
    {
        $this->groups->createGroup($request->validated());
        return redirect()->route('groups.index')->with('status', 'Группа добавлена.');
    }

    public function apiStore(StoreRequest $request): JsonResponse
    {
        return response()->json($this->groups->createGroup($request->validated()), 201, [], JSON_UNESCAPED_UNICODE);
    }

    public function edit(Group $group): View
    {
        return view('groups.form', compact('group'));
    }

    public function update(StoreRequest $request, Group $group): RedirectResponse
    {
        $group->update($request->validated());
        return redirect()->route('groups.index')->with('status', 'Группа обновлена.');
    }

    public function destroy(Group $group): RedirectResponse
    {
        if ($group->students()->exists()) {
            return back()->withErrors(['group' => 'Нельзя удалить группу, пока в ней есть студенты.']);
        }
        $group->delete();
        return redirect()->route('groups.index')->with('status', 'Группа удалена.');
    }
}
