@extends('layout')
@section('title', 'Группы')
@section('content')
<div class="page-heading"><div><p class="eyebrow">Колледж / Справочник</p><h1>Группы</h1><p class="muted">Учебные группы, курсы и специальности.</p></div><a class="button primary" href="{{ route('groups.create') }}">+ Добавить группу</a></div>
<section class="card"><div class="table-wrap"><table><thead><tr><th>Название</th><th>Курс</th><th>Специальность</th><th>Студентов</th><th></th></tr></thead><tbody>
@forelse ($groups as $group)
<tr><td><strong>{{ $group->name }}</strong></td><td>{{ $group->course }}</td><td>{{ $group->specialty }}</td><td>{{ $group->students_count }}</td><td class="actions"><a href="{{ route('groups.edit', $group) }}">Изменить</a><form method="post" action="{{ route('groups.destroy', $group) }}" onsubmit="return confirm('Удалить группу?')">@csrf @method('DELETE')<button type="submit" class="text-danger">Удалить</button></form></td></tr>
@empty <tr><td colspan="5" class="empty">Групп пока нет. <a href="{{ route('groups.create') }}">Создать первую</a></td></tr>
@endforelse
</tbody></table></div><div class="pagination">{{ $groups->links() }}</div></section>
@endsection
