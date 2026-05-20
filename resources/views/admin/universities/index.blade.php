@extends('layouts.admin')

@section('title', 'Управление вузами и колледжами')

@section('content')

<!-- Шапка страницы -->
<div style="background: #B6C4EB; border-radius: 22px; padding: 30px;  margin-top: 30px;margin-bottom: 30px; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 20px;">
    <div>
        <h1 style="font-size: 32px; font-weight: 600; margin-bottom: 5px; color: #323265;">Управление вузами и колледжами</h1>
        <p style="color: #323265; opacity: 0.9;">Добавление, редактирование и удаление учебных заведений</p>
    </div>
    <a href="{{ route('admin.universities.create') }}" style="display: inline-block; padding: 12px 24px; background: #E31E25; border-radius: 25px; color: white; text-decoration: none; font-weight: 500;">+ Добавить вуз</a>
</div>

<!-- Сообщения -->
@if(session('success'))
    <div style="background: #d4edda; color: #155724; padding: 15px; border-radius: 16px; margin-bottom: 30px; border: 1px solid #c3e6cb;">
        {{ session('success') }}
    </div>
@endif

<!-- Таблица -->
<div style="background: white; border-radius: 22px; box-shadow: 0 4px 20px rgba(0,0,0,0.05); overflow: hidden;">
    <div style="overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="background: white; color: black;">
                    <th style="padding: 15px; text-align: left;">ID</th>
                    <th style="padding: 15px; text-align: left;">Название</th>
                    <th style="padding: 15px; text-align: left;">Город</th>
                    <th style="padding: 15px; text-align: left;">Рейтинг</th>
                    <th style="padding: 15px; text-align: left;">Действия</th>
                </tr>
            </thead>
            <tbody>
                @foreach($universities as $university)
                    <tr style="border-bottom: 1px solid #eee;">
                        <td style="padding: 15px;">{{ $university->university_id }}</td>
                        <td style="padding: 15px; font-weight: 500;">{{ $university->name }}</td>
                        <td style="padding: 15px;">{{ $university->city }}</td>
                        <td style="padding: 15px;"> {{ $university->rating ?? '—' }}</td>
                        <td style="padding: 15px;">
                            <div style="display: flex; gap: 10px;">
                                <a href="{{ route('admin.universities.edit', $university) }}" style="background: #B6C4EB; color: #323265; padding: 6px 14px; border-radius: 20px; text-decoration: none; font-size: 13px;"> Редактировать</a>
                                <form action="{{ route('admin.universities.destroy', $university) }}" method="POST" onsubmit="return confirm('Удалить вуз?')" style="display: inline;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" style="background: #dc3545; color: white; border: none; padding: 6px 14px; border-radius: 20px; cursor: pointer; font-size: 13px;"> Удалить</button>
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
@if($universities->hasPages())
    <div style="display: flex; justify-content: center; gap: 8px; flex-wrap: wrap; margin-top: 30px;">
        {{-- Previous Page Link --}}
        @if($universities->onFirstPage())
            <span style="padding: 8px 14px; background: #f5f7fa; border-radius: 12px; color: #999;">← Назад</span>
        @else
            <a href="{{ $universities->previousPageUrl() }}" style="padding: 8px 14px; background: white; border-radius: 12px; color: #323265; text-decoration: none; border: 1px solid #ddd;">← Назад</a>
        @endif

        {{-- Pagination Elements --}}
        @foreach($universities->links()->elements as $element)
            @if(is_string($element))
                <span style="padding: 8px 14px; background: #f5f7fa; border-radius: 12px; color: #999;">{{ $element }}</span>
            @endif

            @if(is_array($element))
                @foreach($element as $page => $url)
                    @if($page == $universities->currentPage())
                        <span style="padding: 8px 14px; background: #E31E25; border-radius: 12px; color: white;">{{ $page }}</span>
                    @else
                        <a href="{{ $url }}" style="padding: 8px 14px; background: white; border-radius: 12px; color: #323265; text-decoration: none; border: 1px solid #ddd;">{{ $page }}</a>
                    @endif
                @endforeach
            @endif
        @endforeach

        {{-- Next Page Link --}}
        @if($universities->hasMorePages())
            <a href="{{ $universities->nextPageUrl() }}" style="padding: 8px 14px; background: white; border-radius: 12px; color: #323265; text-decoration: none; border: 1px solid #ddd;">Далее →</a>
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