@extends('layouts.app')

@section('title', 'Все специальности')

@section('content')

<!-- Шапка страницы -->
<div style="background: #B6C4EB; border-radius: 22px; padding: 40px; margin-bottom: 40px; color: black; text-align: center;">
    <h1 style="font-size: 36px; font-weight: 600; margin-bottom: 15px;"> Все специальности</h1>
    <p style="font-size: 18px; opacity: 0.9;">Направления подготовки в вузах и колледжах России</p>
</div>

<!-- Форма поиска и фильтрации -->
<div style="background: white; border-radius: 22px; box-shadow: 0 4px 20px rgba(0,0,0,0.05); padding: 30px; margin-bottom: 40px;">
    <form method="GET" action="{{ route('programs.index') }}" style="display: flex; flex-wrap: wrap; gap: 20px; align-items: flex-end;">
        <div style="flex: 2; min-width: 200px;">
            <label style="display: block; color: #323265; font-weight: 500; margin-bottom: 8px;"> Поиск по названию специальности</label>
            <input type="text" name="search" class="form-control" value="{{ request('search') }}" placeholder="Например: Программная инженерия" style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 12px;">
        </div>
        <div style="flex: 1; min-width: 150px;">
            <label style="display: block; color: #323265; font-weight: 500; margin-bottom: 8px;"> Уровень образования</label>
            <select name="level" class="form-control" style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 12px;">
                <option value="all">Все уровни</option>
                <option value="spo" {{ request('level') == 'spo' ? 'selected' : '' }}>СПО (колледж)</option>
                <option value="bachelor" {{ request('level') == 'bachelor' ? 'selected' : '' }}>Бакалавриат</option>
                <option value="master" {{ request('level') == 'master' ? 'selected' : '' }}>Магистратура</option>
                <option value="specialist" {{ request('level') == 'specialist' ? 'selected' : '' }}>Специалитет</option>
                <option value="postgraduate" {{ request('level') == 'postgraduate' ? 'selected' : '' }}>Аспирантура</option>
            </select>
        </div>
        <div style="flex: 1; min-width: 150px;">
            <label style="display: block; color: #323265; font-weight: 500; margin-bottom: 8px;"> Город</label>
            <select name="city" class="form-control" style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 12px;">
                <option value="all">Все города</option>
                @foreach($cities as $city)
                    <option value="{{ $city }}" {{ request('city') == $city ? 'selected' : '' }}>{{ $city }}</option>
                @endforeach
            </select>
        </div>
        <div style="flex: 1; min-width: 150px;">
            <label style="display: block; color: #323265; font-weight: 500; margin-bottom: 8px;">Сортировать по</label>
            <select name="sort" class="form-control" style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 12px;">
                <option value="name" {{ request('sort') == 'name' ? 'selected' : '' }}>Названию (А-Я)</option>
                <option value="price" {{ request('sort') == 'price' ? 'selected' : '' }}>Цене (возрастание)</option>
                <option value="budget_places" {{ request('sort') == 'budget_places' ? 'selected' : '' }}>Бюджетным местам</option>
            </select>
        </div>
        <div style="display: flex; gap: 10px;">
            <button type="submit" style="padding: 12px 24px; background: #E31E25; border: none; border-radius: 25px; color: white; font-weight: 500; cursor: pointer; font-size: 14px;">Применить</button>
            <a href="{{ route('programs.index') }}" style="padding: 12px 24px; background: #B6C4EB; border-radius: 25px; color: #323265; text-decoration: none; font-weight: 500; font-size: 14px;">Сбросить</a>
        </div>
    </form>
</div>

<!-- Результаты поиска -->
<div style="margin-bottom: 30px;">
    <p style="color: #666; font-size: 16px;">Найдено специальностей: <strong>{{ $programs->total() }}</strong></p>
</div>

<!-- Сетка карточек специальностей -->
<div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 30px; margin-bottom: 50px;">
    @foreach($programs as $program)
       @php
    $code = $program->code;
    if (str_contains($code, '.02.')) {
        $educationBadge = 'СПО';
        $badgeColor = '#28a745';
    } elseif (str_contains($code, '.03.')) {
        $educationBadge = 'Бакалавриат';
        $badgeColor = '#2a5298';
    } elseif (str_contains($code, '.04.')) {
        $educationBadge = 'Магистратура';
        $badgeColor = '#17a2b8';
    } elseif (str_contains($code, '.05.')) {
        $educationBadge = 'Специалитет';
        $badgeColor = '#fd7e14';
    } elseif (str_contains($code, '.06.')) {
        $educationBadge = 'Аспирантура';
        $badgeColor = '#6c757d';
    } else {
        $educationBadge = 'Бакалавриат';
        $badgeColor = '#2a5298';
    }
    $totalScore = rand(180, 320);
    $formMapping = [
        'full-time' => 'Очная',
        'part-time' => 'Очно-заочная',
        'extramural' => 'Заочная',
        'distance' => 'Дистанционная',
    ];
    $studyForm = $formMapping[$program->study_form ?? 'full-time'] ?? 'Очная';
@endphp
        
        <div style="background: white; border-radius: 16px; box-shadow: 0 4px 20px rgba(0,0,0,0.08); transition: transform 0.2s; display: flex; flex-direction: column; height: 100%;">
            <div style="padding: 20px; flex: 1;">
                <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 10px;">
                    <h3 style="color: #000; font-size: 18px; font-weight: 600; margin: 0; line-height: 1.3;">{{ $program->name }}</h3>
                    <div style="background: {{ $badgeColor }}; color: white; padding: 4px 10px; border-radius: 20px; font-size: 12px; font-weight: 500; white-space: nowrap;">
                        {{ $educationBadge }}
                    </div>
                </div>
                <p style="color: #666; font-size: 14px; margin-bottom: 8px;"> Код: {{ $program->code }}</p>
                <p style="color: #555; font-size: 14px; margin-bottom: 8px;"> {{ $program->university->name ?? 'Вуз не указан' }}</p>
                <p style="color: #666; font-size: 14px; margin-bottom: 8px;"> {{ $program->university->city ?? 'Город не указан' }}</p>
                @if($program->budget_places > 0)
                    <p style="color: #E31E25; font-size: 14px;"> {{ $program->budget_places }} бюджетных мест</p>
                @else
                    <p style="color: #E31E25; font-size: 14px;">{{ number_format($program->price, 0, ',', ' ') }} ₽/год</p>
                @endif
            </div>
            <div style="padding: 0 20px 20px 20px;">
                <a href="{{ route('programs.show', $program) }}" style="display: block; width: 100%; padding: 12px; background: #323265; border-radius: 25px; color: white; text-decoration: none; font-weight: 500; text-align: center;">Подробнее</a>
            </div>
        </div>
    @endforeach
</div>

<!-- Пагинация -->
<div style="margin-top: 30px;">
    {{ $programs->appends(request()->query())->links('pagination::bootstrap-4') }}
</div>

<!-- Кнопка на главную -->
<div style="text-align: center; margin-top: 40px;">
    <a href="{{ url('/') }}#specialties" style="display: inline-block; padding: 12px 30px; background: #B6C4EB; border-radius: 25px; color: #323265; text-decoration: none; font-weight: 500;">На главную</a>
</div>

@endsection