@extends('layout')
@section('title', $group->exists ? 'Редактировать группу' : 'Новая группа')
@section('content')
<div class="page-heading"><div><p class="eyebrow">Группы / {{ $group->exists ? 'Редактирование' : 'Новая запись' }}</p><h1>{{ $group->exists ? 'Редактировать группу' : 'Новая группа' }}</h1></div><a class="back-link" href="{{ route('groups.index') }}">← К списку</a></div>
<section class="card form-card"><form method="post" action="{{ $group->exists ? route('groups.update', $group) : route('groups.store') }}">@csrf @if ($group->exists) @method('PUT') @endif
<div class="form-grid"><label><span>Название группы *</span><input name="name" value="{{ old('name', $group->name) }}" maxlength="50" required placeholder="ИС-21"></label><label><span>Курс *</span><select name="course" required><option value="">Выберите курс</option>@for ($course = 1; $course <= 6; $course++)<option value="{{ $course }}" @selected((string) old('course', $group->course) === (string) $course)>{{ $course }}</option>@endfor</select></label><label class="wide"><span>Специальность *</span><input name="specialty" value="{{ old('specialty', $group->specialty) }}" maxlength="255" required placeholder="Информационные системы"></label></div>
<div class="form-actions"><button class="button primary" type="submit">{{ $group->exists ? 'Сохранить изменения' : 'Добавить группу' }}</button><a class="button ghost" href="{{ route('groups.index') }}">Отмена</a></div></form></section>
@endsection
