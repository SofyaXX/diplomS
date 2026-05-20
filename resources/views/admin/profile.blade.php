@extends('layouts.admin')

@section('title', 'Профиль администратора')

@section('content')

<!-- Шапка страницы -->
<div style="background: #B6C4EB; border-radius: 22px; padding: 30px; margin-bottom: 30px;margin-top: 30px; text-align: center;">
    <h1 style="font-size: 32px; font-weight: 600; margin-bottom: 5px; color: #323265;"> Профиль администратора</h1>
    <p style="color: #323265; opacity: 0.9;">Управление личными данными</p>
</div>

<!-- Информация о пользователе -->
<div style="display: grid; grid-template-columns: 1fr 2fr; gap: 30px; margin-bottom: 40px;">
    
    <!-- Левая карточка: аватар и роль -->
    <div style="background: white; border-radius: 22px; box-shadow: 0 4px 20px rgba(0,0,0,0.05); padding: 30px; text-align: center;">
        <div style="width: 100px; height: 100px; background: #323265; border-radius: 50%; display: flex; align-items: center; justify-content: center; margin: 0 auto 20px;">
            <span style="font-size: 48px; color: white;">👨‍💻</span>
        </div>
        <h2 style="color: #323265; font-size: 24px; margin-bottom: 5px;">{{ $user->name }}</h2>
        <div style="background: #E31E25; color: white; padding: 4px 12px; border-radius: 20px; display: inline-block; font-size: 14px; margin-bottom: 20px;">
            {{ $user->role == 'admin' ? 'Администратор' : 'Пользователь' }}
        </div>
        
        <div style="border-top: 1px solid #eee; padding-top: 20px; text-align: left;">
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
            <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 15px;">
                <span style="font-size: 20px;"></span>
                <div>
                    <p style="color: #999; font-size: 12px; margin: 0;">Дата рождения</p>
                    <p style="color: #333; margin: 0;">{{ $user->date_of_birth }}</p>
                </div>
            </div>
            @endif
            <div style="display: flex; align-items: center; gap: 12px;">
                <span style="font-size: 20px;"></span>
                <div>
                    <p style="color: #999; font-size: 12px; margin: 0;">Зарегистрирован</p>
                    <p style="color: #333; margin: 0;">{{ $user->created_at->format('d.m.Y') }}</p>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Правая карточка: информация о доступе -->
    <div style="background: white; border-radius: 22px; box-shadow: 0 4px 20px rgba(0,0,0,0.05); padding: 30px;">
        <h3 style="color: #323265; font-size: 22px; margin-bottom: 20px;"> Информация о доступе</h3>
        
        <div style="background: #f5f7fa; border-radius: 16px; padding: 20px; margin-bottom: 20px;">
            <div style="display: flex; align-items: center; gap: 15px; margin-bottom: 15px;">
                <div style="width: 40px; height: 40px; background: #E31E25; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                    <span style="color: white;"></span>
                </div>
                <div>
                    <p style="color: #323265; font-weight: 600; margin: 0;">Административный доступ</p>
                    <p style="color: #666; font-size: 13px; margin: 0;">Полный доступ к управлению сайтом</p>
                </div>
            </div>
            <div style="display: flex; align-items: center; gap: 15px;">
                <div style="width: 40px; height: 40px; background: #B6C4EB; border-radius: 50%; display: flex; align-items: center; justify-content: center;">
                    <span style="color: #323265;"></span>
                </div>
                <div>
                    <p style="color: #323265; font-weight: 600; margin: 0;">Управление данными</p>
                    <p style="color: #666; font-size: 13px; margin: 0;">Добавление, редактирование и удаление вузов и программ</p>
                </div>
            </div>
        </div>
        
        <div style="background: #fff3cd; border-radius: 16px; padding: 15px;">
            <p style="color: #856404; margin: 0; font-size: 14px;">
                 Вы имеете полный доступ к управлению контентом. Будьте внимательны при удалении данных.
            </p>
        </div>
    </div>
    
</div>

<!-- Кнопка выхода -->
<div style="text-align: center; margin-bottom: 40px;">
    <form method="POST" action="{{ route('logout') }}" style="display: inline;">
        @csrf
        <button type="submit" style="padding: 12px 30px; background: #dc3545; border: none; border-radius: 25px; color: white; font-weight: 500; cursor: pointer;"> Выйти из аккаунта</button>
    </form>
</div>

<!-- Кнопка на главную админки -->
<div style="text-align: center;">
    <a href="{{ route('admin.dashboard') }}" style="display: inline-block; padding: 10px 24px; background: #B6C4EB; border-radius: 25px; color: #323265; text-decoration: none; font-weight: 500;"> Назад в панель управления</a>
</div>

@endsection