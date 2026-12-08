@extends('layout')
@section('title', $student->exists ? 'Редактировать студента' : 'Новый студент')
@section('content')
<div class="page-heading"><div><p class="eyebrow">Студенты / {{ $student->exists ? 'Редактирование' : 'Новая запись' }}</p><h1>{{ $student->exists ? 'Редактировать студента' : 'Новый студент' }}</h1></div><a class="back-link" href="{{ route('students.index') }}">← К списку</a></div>
<section class="card form-card"><form method="post" action="{{ $student->exists ? route('students.update', $student) : route('students.store') }}">
    @csrf @if ($student->exists) @method('PUT') @endif
    <div class="form-grid">
        <label><span>Фамилия *</span><input name="last_name" value="{{ old('last_name', $student->last_name) }}" required maxlength="255"></label>
        <label><span>Имя *</span><input name="first_name" value="{{ old('first_name', $student->first_name) }}" required maxlength="255"></label>
        <label><span>Отчество</span><input name="middle_name" value="{{ old('middle_name', $student->middle_name) }}" maxlength="255"></label>
        <label><span>Группа *</span><select name="group_id" required><option value="">Выберите группу</option>@foreach ($groups as $group)<option value="{{ $group->id }}" @selected((string) old('group_id', $student->group_id) === (string) $group->id)>{{ $group->name }} · {{ $group->course }} курс</option>@endforeach</select></label>
        <label><span>Email *</span><input type="email" name="email" value="{{ old('email', $student->email) }}" required maxlength="255"></label>
        <label><span>Телефон</span><input type="tel" name="phone" value="{{ old('phone', $student->phone) }}" maxlength="20"></label>
        <label><span>Дата рождения</span><input type="date" name="birth_date" value="{{ old('birth_date', $student->birth_date?->format('Y-m-d')) }}"></label>
        <label><span>Статус *</span><select name="is_active"><option value="1" @selected((string) old('is_active', $student->exists ? (int) $student->is_active : 1) === '1')>Учится</option><option value="0" @selected((string) old('is_active', $student->exists ? (int) $student->is_active : 1) === '0')>Неактивен</option></select></label>
    </div>
    @if ($groups->isEmpty())<p class="hint">Сначала <a href="{{ route('groups.create') }}">создайте группу</a>.</p>@endif
    <div class="form-actions"><button class="button primary" type="submit" @disabled($groups->isEmpty())>{{ $student->exists ? 'Сохранить изменения' : 'Добавить студента' }}</button><a class="button ghost" href="{{ route('students.index') }}">Отмена</a></div>
</form></section>
@endsection
