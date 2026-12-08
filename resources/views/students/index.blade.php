@extends('layout')
@section('title', 'Студенты')
@section('content')
<div class="page-heading">
    <div><p class="eyebrow">Колледж / Справочник</p><h1>Студенты</h1><p class="muted">Поиск, просмотр и управление записями студентов.</p></div>
    <a class="button primary" href="{{ route('students.create') }}">+ Добавить студента</a>
</div>
<section class="card">
    <form class="filters" method="get" action="{{ route('students.index') }}">
        <label><span>Поиск</span><input name="search" value="{{ request('search') }}" placeholder="Фамилия, имя или email"></label>
        <label><span>Группа</span><select name="group_id"><option value="">Все группы</option>@foreach ($groups as $group)<option value="{{ $group->id }}" @selected((string) request('group_id') === (string) $group->id)>{{ $group->name }}</option>@endforeach</select></label>
        <button class="button secondary" type="submit">Найти</button>
        @if (request()->hasAny(['search', 'group_id'])) <a class="clear-link" href="{{ route('students.index') }}">Сбросить</a> @endif
    </form>
    <div class="table-wrap"><table><thead><tr><th>Студент</th><th>Группа</th><th>Контакты</th><th>Статус</th><th></th></tr></thead><tbody>
    @forelse ($students as $student)
        <tr><td><strong>{{ $student->full_name }}</strong><small>№ {{ $student->id }}</small></td><td>{{ $student->group->name }}</td><td>{{ $student->email }}<small>{{ $student->phone ?: 'Телефон не указан' }}</small></td><td><span class="badge {{ $student->is_active ? 'active' : 'inactive' }}">{{ $student->is_active ? 'Учится' : 'Неактивен' }}</span></td><td class="actions"><a href="{{ route('students.edit', $student) }}">Изменить</a><form method="post" action="{{ route('students.destroy', $student) }}" onsubmit="return confirm('Удалить студента?')">@csrf @method('DELETE')<button class="text-danger" type="submit">Удалить</button></form></td></tr>
    @empty
        <tr><td colspan="5" class="empty">Студенты пока не найдены. <a href="{{ route('students.create') }}">Добавить первого</a></td></tr>
    @endforelse
    </tbody></table></div>
    <div class="pagination">{{ $students->links() }}</div>
</section>
@endsection
