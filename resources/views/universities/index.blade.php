@extends('layouts.app')

@section('title', 'Рейтинг вузов')

@section('content')

<!-- Шапка страницы -->
<div style="background: #B6C4EB; border-radius: 22px; padding: 40px; margin-bottom: 40px; color: black; text-align: center;">
    <h1 style="font-size: 36px; font-weight: 600; margin-bottom: 15px;"> Рейтинг вузов России</h1>
    <p style="font-size: 18px; opacity: 0.9;">Рейтинг основан на данных об образовательных программах, отзывах студентов и экспертных оценках</p>
</div>

<!-- Форма поиска и фильтрации -->
<div style="background: white; border-radius: 22px; box-shadow: 0 4px 20px rgba(0,0,0,0.05); padding: 30px; margin-bottom: 40px;">
    <form method="GET" action="{{ route('universities.index') }}" style="display: flex; flex-wrap: wrap; gap: 20px; align-items: flex-end;">
        <div style="flex: 2; min-width: 200px;">
            <label style="display: block; color: #323265; font-weight: 500; margin-bottom: 8px;"> Поиск по названию или городу</label>
            <input type="text" name="search" class="form-control" value="{{ request('search') }}" placeholder="Например: МГУ или Москва" style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 12px;">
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
                <option value="rating" {{ request('sort') == 'rating' ? 'selected' : '' }}>Рейтингу (по убыванию)</option>
                <option value="name" {{ request('sort') == 'name' ? 'selected' : '' }}>Названию (А-Я)</option>
                <option value="city" {{ request('sort') == 'city' ? 'selected' : '' }}>Городу (А-Я)</option>
            </select>
        </div>
        <div style="display: flex; gap: 10px;">
            <button type="submit" style="padding: 12px 24px; background: #E31E25; border: none; border-radius: 25px; color: white; font-weight: 500; cursor: pointer; font-size:14px;">Применить</button>
            <a href="{{ route('universities.index') }}" style="padding: 12px 24px; background: #B6C4EB; border-radius: 25px; color: #323265; text-decoration: none; font-weight: 500;font-size:14px;">Сбросить</a>
        </div>
    </form>
</div>

<!-- Результаты поиска -->
<div style="margin-bottom: 30px;">
    <p style="color: #666; font-size: 16px;">Найдено вузов: <strong>{{ $universities->total() }}</strong></p>
</div>

<!-- Сетка карточек вузов -->
<div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 30px; margin-bottom: 50px;">
    @foreach($universities as $university)
        <div style="background: white; border-radius: 16px; box-shadow: 0 4px 20px rgba(0,0,0,0.08); transition: transform 0.2s; display: flex; flex-direction: column; height: 100%;">
            <div style="padding: 20px; flex: 1;">
                <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 10px;">
                    <h3 style="color: #000; font-size: 20px; font-weight: 600; margin: 0; line-height: 1.3;">{{ $university->name }}</h3>
                    <div style="background: #E31E25; color: white; padding: 4px 10px; border-radius: 20px; font-size: 14px; font-weight: 500; white-space: nowrap;">
                         {{ $university->rating ?? '—' }}
                    </div>
                </div>
                <p style="color: #666; margin-bottom: 15px;"> {{ $university->city }}</p>
                <p style="color: #555; font-size: 14px; line-height: 1.5; margin-bottom: 15px;">{{ Str::limit($university->description, 120) }}</p>
                <p style="color: #E31E25; font-size: 16px;"> {{ $university->programs->count() }} программ</p>
            </div>
            <div style="padding: 0 20px 20px 20px;">
                <a href="{{ route('universities.show', $university) }}" style="display: block; width: 100%; padding: 12px; background: #323265; border-radius: 25px; color: white; text-decoration: none; font-weight: 500; text-align: center;">Подробнее</a>
            </div>
        </div>
    @endforeach
</div>

<!-- Пагинация -->
<div style="margin-top: 30px;">
    {{ $universities->appends(request()->query())->links('pagination::bootstrap-4') }}
</div>

<!-- Кнопка на главную -->
<div style="text-align: center; margin-top: 40px;">
    <a href="{{ url('/') }}#rating" style="display: inline-block; padding: 12px 30px; background: #B6C4EB; border-radius: 25px; color: #323265; text-decoration: none; font-weight: 500;">На главную</a>
</div>

@endsection