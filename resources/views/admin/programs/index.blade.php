@extends('layouts.admin')

@section('title', 'Управление программами')

@section('content')

<!-- Шапка страницы -->
<div style="background: #B6C4EB; border-radius: 22px; padding: 30px; margin-bottom: 30px;margin-top: 30px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 20px;">
    <div>
        <h1 style="font-size: 32px; font-weight: 600; margin-bottom: 5px; color: #323265;"> Управление программами</h1>
        <p style="color: #323265; opacity: 0.9;">Добавление, редактирование и удаление образовательных программ</p>
    </div>
    <a href="{{ route('admin.programs.create') }}" style="display: inline-block; padding: 12px 24px; background: #E31E25; border-radius: 25px; color: white; text-decoration: none; font-weight: 500;">+ Добавить программу</a>
</div>

<!-- Сообщения -->
@if(session('success'))
    <div style="background: #d4edda; color: #155724; padding: 15px; border-radius: 16px; margin-bottom: 30px; border: 1px solid #c3e6cb;">
        {{ session('success') }}
    </div>
@endif

<!-- Таблица -->
<div style="background: white; border-radius: 22px; box-shadow: 0 4px 20px rgba(0,0,0,0.05); overflow-x: auto;">
    <table style="width: 100%; border-collapse: collapse; min-width: 800px;">
        <thead>
            <tr style="background: #ffffff; color: black;">
                <th style="padding: 15px; text-align: left;">ID</th>
                <th style="padding: 15px; text-align: left;">Название</th>
                <th style="padding: 15px; text-align: left;">Код</th>
                <th style="padding: 15px; text-align: left;">Вуз</th>
                <th style="padding: 15px; text-align: left;">Город</th>
                <th style="padding: 15px; text-align: left; text-align: center;">Бюджетные места</th>
                <th style="padding: 15px; text-align: left; min-width: 130px;">Цена</th>
                <th style="padding: 15px; text-align: left;">Действия</th>
             </tr>
        </thead>
        <tbody>
            @foreach($programs as $program)
                <tr style="border-bottom: 1px solid #eee;">
                    <td style="padding: 15px;">{{ $program->program_id }}</td>
                    <td style="padding: 15px; font-weight: 500;">{{ $program->name }}</td>
                    <td style="padding: 15px;">{{ $program->code }}</td>
                    <td style="padding: 15px;">{{ $program->university->name ?? '—' }}</td>
                    <td style="padding: 15px;">{{ $program->university->city ?? '—' }}</td>
                    <td style="padding: 15px; text-align: center;">
                        @if($program->budget_places > 0)
                            <span style="color: #28a745;">{{ $program->budget_places }}</span>
                        @else
                            <span style="color: #dc3545;"> Нет</span>
                        @endif
                    </td>
                    <td style="padding: 15px; white-space: nowrap;">{{ number_format($program->price ?? 0, 0, ',', ' ') }} ₽</td>
                    <td style="padding: 15px;">
                        <div style="display: flex; gap: 10px;">
                            <a href="{{ route('admin.programs.edit', $program) }}" style="background: #B6C4EB; color: #323265; padding: 6px 14px; border-radius: 20px; text-decoration: none; font-size: 13px;"> ✏️</a>
                            <form action="{{ route('admin.programs.destroy', $program) }}" method="POST" onsubmit="return confirm('Удалить программу?')" style="display: inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" style="background: #dc3545; color: white; border: none; padding: 6px 14px; border-radius: 20px; cursor: pointer; font-size: 13px;">Удалить</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
</div>

<!-- Пагинация -->
@if($programs->hasPages())
    <div style="display: flex; justify-content: center; gap: 8px; flex-wrap: wrap; margin-top: 30px;">
        {{-- Previous Page Link --}}
        @if($programs->onFirstPage())
            <span style="padding: 8px 14px; background: #f5f7fa; border-radius: 12px; color: #999;">← Назад</span>
        @else
            <a href="{{ $programs->previousPageUrl() }}" style="padding: 8px 14px; background: white; border-radius: 12px; color: #323265; text-decoration: none; border: 1px solid #ddd;">← Назад</a>
        @endif

        {{-- Pagination Elements --}}
        @foreach($programs->links()->elements as $element)
            @if(is_string($element))
                <span style="padding: 8px 14px; background: #f5f7fa; border-radius: 12px; color: #999;">{{ $element }}</span>
            @endif

            @if(is_array($element))
                @foreach($element as $page => $url)
                    @if($page == $programs->currentPage())
                        <span style="padding: 8px 14px; background: #E31E25; border-radius: 12px; color: white;">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}" style="padding: 8px 14px; background: white; border-radius: 12px; color: #323265; text-decoration: none; border: 1px solid #ddd;">{{ $page }}</a>
                    @endif
                @endforeach
            @endif
        @endforeach

        {{-- Next Page Link --}}
        @if($programs->hasMorePages())
            <a href="{{ $programs->nextPageUrl() }}" style="padding: 8px 14px; background: white; border-radius: 12px; color: #323265; text-decoration: none; border: 1px solid #ddd;">Далее →</a>
        @else
            <span style="padding: 8px 14px; background: #f5f7fa; border-radius: 12px; color: #999;">Далее →</span>
        @endif
    </div>
@endif

<!-- Кнопка на главную админки -->
<div style="text-align: center; margin-top: 30px;">
    <a href="{{ route('admin.dashboard') }}" style="display: inline-block; padding: 10px 24px; background: #B6C4EB; border-radius: 25px; color: #323265; text-decoration: none; font-weight: 500;">← Назад в панель управления</a>
</div>

@endsection