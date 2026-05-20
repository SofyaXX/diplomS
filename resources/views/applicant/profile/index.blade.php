@extends('layouts.app')

@section('title', 'Личный кабинет')

@section('content')

<!-- Шапка страницы -->
<div style="background: #B6C4EB; border-radius: 22px; padding: 40px; margin-bottom: 40px; text-align: center;">
    <h1 style="font-size: 36px; font-weight: 600; margin-bottom: 15px; color: #323265;">👤 Личный кабинет</h1>
    <p style="font-size: 18px; color: #323265; opacity: 0.9;">Управляй своими данными и анкетой</p>
</div>

<!-- Основная информация о пользователе -->
<div style="display: grid; grid-template-columns: 1fr 2fr; gap: 30px; margin-bottom: 40px;">
    
    <!-- Левая карточка: информация о пользователе -->
    <div style="background: white; border-radius: 22px; box-shadow: 0 4px 20px rgba(0,0,0,0.05); padding: 25px;">
        <div style="text-align: center; margin-bottom: 20px;">
            <div style="width: 80px; height: 80px; background: #B6C4EB; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 15px;">
                <span style="font-size: 36px; color: white;">👤</span>
            </div>
            <h2 style="color: #323265; font-size: 24px; margin: 0;">{{ $user->name }}</h2>
            <p style="color: #666; margin-top: 5px;">{{ $user->role == 'admin' ? 'Администратор' : 'Абитуриент' }}</p>
        </div>
        
        <div style="border-top: 1px solid #eee; padding-top: 20px;">
            <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 15px;">
                <span style="font-size: 20px;"></span>
                <div>
                    <p style="color: #999; font-size: 12px; margin: 0;">Email</p>
                    <p style="color: #333; margin: 0;">{{ $user->email }}</p>
                </div>
            </div>
            @if($user->tel)
            <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 15px;">
                <span style="font-size: 20px;"></span>
                <div>
                    <p style="color: #999; font-size: 12px; margin: 0;">Телефон</p>
                    <p style="color: #333; margin: 0;">{{ $user->tel }}</p>
                </div>
            </div>
            @endif
            @if($user->date_of_birth)
            <div style="display: flex; align-items: center; gap: 12px;">
                <span style="font-size: 20px;"></span>
                <div>
                    <p style="color: #999; font-size: 12px; margin: 0;">Дата рождения</p>
                    <p style="color: #333; margin: 0;">{{ $user->date_of_birth }}</p>
                </div>
            </div>
            @endif
        </div>
        
        <div style="margin-top: 25px;">
            <a href="{{ route('questionnaire.step') }}" style="display: block; width: 100%; padding: 12px; background: #E31E25; border-radius: 25px; color: white; text-decoration: none; font-weight: 500; text-align: center;"> Редактировать анкету</a>
        </div>
    </div>
    
    <!-- Правая карточка: информация об анкете -->
    <div style="background: white; border-radius: 22px; box-shadow: 0 4px 20px rgba(0,0,0,0.05); padding: 25px;">
        <h3 style="color: #323265; font-size: 22px; margin-bottom: 20px;"> Моя анкета</h3>
        
        @if($profile)
            <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 15px;">
                <div>
                    <p style="color: #999; font-size: 12px; margin-bottom: 4px;">Текущий уровень образования</p>
                    <p style="color: #333; font-weight: 500;">
                        @if($profile->current_education_level == 'school')  Школа (9-11 классы)
                        @elseif($profile->current_education_level == 'spo')  СПО (колледж/техникум)
                        @elseif($profile->current_education_level == 'bachelor')  Бакалавриат
                        @elseif($profile->current_education_level == 'specialist')  Специалитет
                        @elseif($profile->current_education_level == 'master')  Магистратура
                        @elseif($profile->current_education_level == 'postgraduate')  Аспирантура / Ординатура
                        @else Не указано
                        @endif
                    </p>
                </div>
                <div>
                    <p style="color: #999; font-size: 12px; margin-bottom: 4px;">Ищет уровень образования</p>
                    <p style="color: #333; font-weight: 500;">
                        @if($profile->target_education_level == 'spo')  СПО (колледж/техникум)
                        @elseif($profile->target_education_level == 'bachelor')  Бакалавриат
                        @elseif($profile->target_education_level == 'specialist')  Специалитет
                        @elseif($profile->target_education_level == 'master') Магистратура
                        @elseif($profile->target_education_level == 'postgraduate')  Аспирантура / Ординатура
                        @else Не указано
                        @endif
                    </p>
                </div>
                <div>
                    <p style="color: #999; font-size: 12px; margin-bottom: 4px;">Любимые предметы</p>
                    <p style="color: #333; font-weight: 500;">{{ $profile->favorite_subjects ? implode(', ', json_decode($profile->favorite_subjects, true) ?? []) : 'Не указано' }}</p>
                </div>
                <div>
                    <p style="color: #999; font-size: 12px; margin-bottom: 4px;">Желаемая профессия</p>
                    <p style="color: #333; font-weight: 500;">{{ $profile->desired_career ? implode(', ', json_decode($profile->desired_career, true) ?? []) : 'Не указано' }}</p>
                </div>
                <div>
                    <p style="color: #999; font-size: 12px; margin-bottom: 4px;">Форма обучения</p>
                    <p style="color: #333; font-weight: 500;">{{ $profile->study_form ? implode(', ', json_decode($profile->study_form, true) ?? []) : 'Не указано' }}</p>
                </div>
                <div>
                    <p style="color: #999; font-size: 12px; margin-bottom: 4px;">Средний балл аттестата</p>
                    <p style="color: #333; font-weight: 500;">{{ $profile->average_grade ?? 'Не указано' }}</p>
                </div>
                <div>
                    <p style="color: #999; font-size: 12px; margin-bottom: 4px;">Общий балл ЕГЭ</p>
                    <p style="color: #333; font-weight: 500;">{{ $profile->total_ege_score ?? 'Не указано' }}</p>
                </div>
                <div>
                    <p style="color: #999; font-size: 12px; margin-bottom: 4px;">Бюджет</p>
                    <p style="color: #333; font-weight: 500;">
                        @if($profile->budget_level == 'budget')  Только бюджетные места
                        @elseif($profile->budget_level == 'low') Низкий (до 150 000 ₽/год)
                        @elseif($profile->budget_level == 'middle')  Средний (150 000 - 350 000 ₽/год)
                        @elseif($profile->budget_level == 'high')  Высокий (от 350 000 ₽/год)
                        @else Не указано
                        @endif
                    </p>
                </div>
                <div>
                    <p style="color: #999; font-size: 12px; margin-bottom: 4px;">География</p>
                    <p style="color: #333; font-weight: 500;">{{ $profile->city ?? 'Не указан' }} @if($profile->ready_to_relocate) (готов к переезду) @endif</p>
                </div>
            </div>
            
            @if($profile->ege_scores)
                @php
                    $egeScores = json_decode($profile->ege_scores, true);
                @endphp
                @if(is_array($egeScores) && count(array_filter($egeScores)) > 0)
                    <hr style="margin: 20px 0;">
                    <h4 style="color: #323265; margin-bottom: 15px;"> Баллы ЕГЭ по предметам</h4>
                    <div style="display: grid; grid-template-columns: repeat(2, 1fr); gap: 10px;">
                        @foreach($egeScores as $subject => $score)
                            @if($score)
                                <div><strong>{{ $subject }}:</strong> {{ $score }} баллов</div>
                            @endif
                        @endforeach
                    </div>
                @endif
            @endif
        @else
            <p style="color: #666; text-align: center; padding: 30px;">Анкета не заполнена</p>
        @endif
    </div>
</div>

<!-- Кнопка выхода -->
<div style="text-align: center; margin-bottom: 40px;">
    <form method="POST" action="{{ route('logout') }}" style="display: inline;">
        @csrf
        <button type="submit" style="padding: 12px 30px; background: #dc3545; border: none; border-radius: 25px; color: white; font-weight: 500; cursor: pointer;"> Выйти из аккаунта</button>
    </form>
</div>

@endsection