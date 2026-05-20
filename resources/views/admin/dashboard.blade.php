@extends('layouts.admin')

@section('title', 'Панель управления')

@section('content')

<!-- Шапка страницы -->


<!-- Сообщения об ошибках -->
@if(session('error'))
    <div style="background: #f8d7da; color: #721c24; padding: 15px; border-radius: 16px; margin-bottom: 30px; border: 1px solid #f5c6cb; ">
        {{ session('error') }}
    </div>
@endif

@if(session('success'))
    <div style="background: #d4edda; color: #155724; padding: 15px; border-radius: 16px; margin-bottom: 30px; border: 1px solid #c3e6cb;">
        {{ session('success') }}
    </div>
@endif

<!-- Карточки со статистикой -->
<div style="display: grid; grid-template-columns: repeat(3, 1fr); gap: 30px; margin-bottom: 40px; margin-top:40px;">
    
    <div style="background: white; border-radius: 22px; box-shadow: 0 4px 20px rgba(0,0,0,0.05); padding: 25px; text-align: center;">
        <div style="font-size: 48px; margin-bottom: 10px;"></div>
        <div style="font-size: 32px; font-weight: 700; color: #323265;">{{ $usersCount }}</div>
        <div style="color: #666; margin-top: 5px;">Пользователей</div>
    </div>
    
    <div style="background: white; border-radius: 22px; box-shadow: 0 4px 20px rgba(0,0,0,0.05); padding: 25px; text-align: center;">
        <div style="font-size: 48px; margin-bottom: 10px;"></div>
        <div style="font-size: 32px; font-weight: 700; color: #323265;">{{ $universitiesCount }}</div>
        <div style="color: #666; margin-top: 5px;">Учебных заведений</div>
    </div>
    
    <div style="background: white; border-radius: 22px; box-shadow: 0 4px 20px rgba(0,0,0,0.05); padding: 25px; text-align: center;">
        <div style="font-size: 48px; margin-bottom: 10px;"></div>
        <div style="font-size: 32px; font-weight: 700; color: #323265;">{{ $programsCount }}</div>
        <div style="color: #666; margin-top: 5px;">Программ обучения</div>
    </div>
    
</div>

<!-- Кнопки управления -->
<div style="display: flex; flex-wrap: wrap; gap: 20px; justify-content: center; margin-bottom: 40px;">
    <a href="{{ route('admin.universities.index') }}" style="display: inline-block; padding: 14px 30px; background: #323265; border-radius: 25px; color: white; text-decoration: none; font-weight: 500;"> Управление вузами и колледжами</a>
    <a href="{{ route('admin.programs.index') }}" style="display: inline-block; padding: 14px 30px; background: #E31E25; border-radius: 25px; color: white; text-decoration: none; font-weight: 500;"> Управление программами</a>
</div>
<style>
    /* Пагинация для админки */
.pagination {
    display: flex;
    justify-content: center;
    gap: 8px;
    flex-wrap: wrap;
    margin: 20px 0;
}

.pagination .page-item {
    list-style: none;
}

.pagination .page-link {
    display: inline-block;
    padding: 8px 14px;
    background: white;
    border: 1px solid #ddd;
    border-radius: 12px;
    color: #323265;
    text-decoration: none;
    font-weight: 500;
    font-size: 14px;
    transition: all 0.2s;
}

.pagination .page-link:hover {
    background: #B6C4EB;
    border-color: #B6C4EB;
    color: #323265;
}

.pagination .active .page-link {
    background: #E31E25;
    border-color: #E31E25;
    color: white;
}

.pagination .disabled .page-link {
    background: #f5f7fa;
    color: #999;
    cursor: not-allowed;
}

.pagination .page-link svg {
    width: 16px;
    height: 16px;
    vertical-align: middle;
}
</style>
<!-- Таблица пользователей -->
<div style="background: white; border-radius: 22px; box-shadow: 0 4px 20px rgba(0,0,0,0.05); overflow: hidden;">
    <div style="background: #323265; padding: 20px;">
        <h3 style="color: white; font-size: 20px; margin: 0;">Список пользователей</h3>
    </div>
    
    <div style="overflow-x: auto;">
        @if($allUsers->count() > 0)
            <table style="width: 100%; border-collapse: collapse;">
                <thead>
                    <tr style="background: #f5f7fa; border-bottom: 2px solid #ddd;">
                        <th style="padding: 15px; text-align: left;">ID</th>
                        <th style="padding: 15px; text-align: left;">Имя</th>
                        <th style="padding: 15px; text-align: left;">Email</th>
                        <th style="padding: 15px; text-align: left;">Роль</th>
                        
                        <th style="padding: 15px; text-align: left;">Зарегистрирован</th>
                        <th style="padding: 15px; text-align: left;">Действия</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($allUsers as $user)
                        <tr style="border-bottom: 1px solid #eee;">
                            <td style="padding: 15px;">{{ $user->id }}</td>
                            <td style="padding: 15px; font-weight: 500;">{{ $user->name }}</td>
                            <td style="padding: 15px;">{{ $user->email }}</td>
                            <td style="padding: 15px;">
                                @if($user->role == 'admin')
                                    <span style="background: #E31E25; color: white; padding: 4px 12px; border-radius: 20px; font-size: 12px;">Админ</span>
                                @else
                                    <span style="background: #B6C4EB; color: black; padding: 4px 12px; border-radius: 20px; font-size: 12px;">Абитуриент</span>
                                @endif
                            </td>
                            
                            <td style="padding: 15px;">{{ $user->created_at->format('d.m.Y') }}</td>
                            <td style="padding: 15px;">
                                @if($user->id !== auth()->id())
                                    <form action="{{ route('admin.users.destroy', $user) }}" method="POST" onsubmit="return confirm('Точно удалить пользователя «{{ $user->name }}»? Все его данные будут удалены безвозвратно.');" style="display: inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" style="background: #dc3545; color: white; border: none; padding: 6px 14px; border-radius: 20px; cursor: pointer; font-size: 12px;"> Удалить</button>
                                    </form>
                                @else
                                    <span style="color: #999; background: #f0f0f0; padding: 4px 12px; border-radius: 20px; font-size: 12px;">Вы</span>
                                @endif
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
            
            <!-- Пагинация -->
            <div style="padding: 20px; display: flex; justify-content: center;">
                {{ $allUsers->links() }}
            </div>
        @else
            <p style="padding: 40px; text-align: center; color: #666;">Нет зарегистрированных пользователей</p>
        @endif
    </div>
</div>

@endsection