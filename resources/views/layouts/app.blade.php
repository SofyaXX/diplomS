<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Поступление.ру - Выбери свой путь')</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:ital,wght@0,100..900;1,100..900&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f5f7fa;
            color: #333;
        }
        
        /* Шапка */
        .header {
            background: #323265;
            color: white;
            padding: 0.5rem 0;
            position: relative;
            top: 0;
            z-index: 100;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
        }
        
        .header-content {
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
        }
        
        .logo {
            display: flex;
            align-items: center;
            line-height: 1;
        }
        
        .logo a {
            color: white;
            text-decoration: none;
        }
        
        /* Навигация */
        .nav {
            display: flex;
            align-items: center;
            flex-wrap: wrap;
        }
        
        .nav a {
            color: white;
            text-decoration: none;
            margin-left: 20px;
            transition: opacity 0.3s;
            font-size: 18px;
            display: inline-flex;
            align-items: center;
            margin-top: 10px;
            line-height: 1;
        }
        
        /* Ссылка на профиль (контейнер для картинки) */
        .nav a.profile-link {
            margin-top: 0; /* убираем поднятие для контейнера */
            display: inline-flex;
            align-items: center;
        }
        
        /* Картинка профиля */
        .profile-icon {
            display: block;
            margin-top: 10px; /* опускаем картинку */
        }
        
        .nav a:hover {
            opacity: 0.8;
        }
        
        .nav .btn-outline {
            border: 1px solid white;
            padding: 6px 16px;
            border-radius: 20px;
            
        }
        
        /* Основной контент */
        .main {
            min-height: calc(100vh - 200px);
            padding: 39px 0 40px 0; /* увеличил верхний отступ */
        }
        
        /* Подвал */
        .footer {
            background-color: #2d3748;
            color: #a0aec0;
            text-align: center;
            padding: 20px 0;
            margin-top: 40px;
        }
        
        /* Карточки */
        .card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            padding: 20px;
            transition: transform 0.2s, box-shadow 0.2s;
            position: relative;
        }
        
        .card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.15);
        }
        
        /* Кнопки */
        .btn {
            display: inline-block;
            padding: 10px 24px;
            border-radius: 8px;
            text-decoration: none;
            font-weight: 500;
            transition: all 0.3s;
            cursor: pointer;
            border: none;
        }
        
        .btn-primary {
            background-color: #2a5298;
            color: white;
        }
        
        .btn-primary:hover {
            background-color: #1e3c72;
        }
        
        .btn-success {
            background-color: #28a745;
            color: white;
        }
        
        .btn-outline {
            background: transparent;
            border: 1px solid currentColor;
        }
        
        /* Формы */
        .form-group {
            margin-bottom: 20px;
        }
        
        .form-group label {
            display: block;
            margin-bottom: 8px;
            font-weight: 500;
        }
        
        .form-control {
            width: 100%;
            padding: 10px 12px;
            border: 1px solid #ddd;
            border-radius: 8px;
            font-size: 16px;
        }
        /* Пагинация в стиле сайта */
.pagination {
    display: flex;
    justify-content: center;
    gap: 8px;
    flex-wrap: wrap;
    margin: 30px 0;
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
    width: 18px;
    height: 18px;
    vertical-align: middle;
}
        /* Адаптив */
        @media (max-width: 768px) {
            .header-content {
                flex-direction: column;
                gap: 15px;
            }
            
            .nav a {
                margin: 0 10px;
            }
            
            .container {
                padding: 0 15px;
            }
        }
        
        .alert {
            padding: 12px 20px;
            border-radius: 8px;
            margin-bottom: 20px;
        }
        
        .alert-success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .alert-error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 24px;
        }
        
        .text-center {
            text-align: center;
        }
        
        .mt-4 {
            margin-top: 20px;
        }
        
        hr {
            margin: 20px 0;
            border: none;
            border-top: 1px solid #eee;
        }
        
        /* Сердечко для избранного */
        .favorite-heart {
            cursor: pointer;
            font-size: 24px;
            transition: transform 0.2s;
            background: none;
            border: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        
        .favorite-heart:hover {
            transform: scale(1.1);
        }
        
        .toast-message {
            position: fixed;
            bottom: 20px;
            right: 20px;
            background: #333;
            color: white;
            padding: 12px 24px;
            border-radius: 8px;
            z-index: 1000;
            animation: fadeInOut 2s ease-in-out;
            font-size: 14px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.2);
        }
        
        @keyframes fadeInOut {
            0% { opacity: 0; transform: translateY(20px); }
            15% { opacity: 1; transform: translateY(0); }
            85% { opacity: 1; transform: translateY(0); }
            100% { opacity: 0; transform: translateY(20px); }
        }
        
        /* Плавный скролл по всей странице */
        html {
            scroll-behavior: smooth;
        }
        
      
        
        /* Герой-секция */
        .hero-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }

        #recommendations {
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
    border-radius: 20px;
    padding: 30px;
    margin: 40px 0;
}
    </style>
    @stack('styles')
</head>
<body>
    <header class="header">
        <div class="container">
            <div class="header-content">
                <div class="logo">
                    <a href="{{ url('/') }}"><img src="{{ asset('images/logo.png') }}" alt="Лого" style="width: 188px; height: 66px;"></a>
                </div>
                <nav class="nav">
    <a href="{{ url('/') }}">Главная</a>
    
    @auth
        <!-- Для авторизованных пользователей -->
        <a href="{{ route('questionnaire.step') }}">Анкетирование</a>
        <a href="{{ route('recommendations.index') }}">Рекомендации</a>
        <a href="{{ route('universities.index') }}">Рейтинг вузов</a>
        <a href="{{ route('programs.index') }}">Специальности</a>
        <a href="{{ route('favorites.index') }}">Избранное</a>
        <a href="{{ route('applicant.profile.index') }}" class="profile-link">
            <img src="{{ asset('images/profile-icon.png') }}" alt="Профиль" style="width: 41px; height: 37px;" class="profile-icon">
        </a>
    @else
        <!-- Для НЕавторизованных пользователей -->
        <a href="{{ url('/') }}#about">О нас</a>
        <a href="{{ route('register') }}">Анкетирование</a>
        <a href="{{ route('universities.index') }}">Рейтинг вузов</a>
        <a href="{{ route('programs.index') }}">Специальности</a>
        <a href="{{ route('register') }}" class="profile-link">
            <img src="{{ asset('images/profile-icon.png') }}" alt="Профиль" style="width: 41px; height: 37px;" class="profile-icon">
        </a>
    @endauth
</nav>
            </div>
        </div>
    </header>
    
    <main class="main">
        <div class="container">
            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif
            
            @if(session('error'))
                <div class="alert alert-error">
                    {{ session('error') }}
                </div>
            @endif
            
            @yield('content')
        </div>
    </main>
    
    
    
    @stack('scripts')
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script>
        $(document).ready(function() {
            // Обработка нажатия на сердечко
            $(document).on('click', '.favorite-heart', function(e) {
                e.preventDefault();
                e.stopPropagation();
                
                var button = $(this);
                var programId = button.data('id');
                var isFavorite = button.hasClass('is-favorite');
                var url = isFavorite ? '/favorites/' + programId + '/remove' : '/favorites/' + programId + '/add';
                
                console.log('Sending request to:', url);
                console.log('Is favorite:', isFavorite);
                
                $.ajax({
                    url: url,
                    type: isFavorite ? 'DELETE' : 'POST',
                    data: {
                        _token: '{{ csrf_token() }}'
                    },
                    success: function(response) {
                        console.log('Success:', response);
                        if (response.status === 'added') {
                            button.addClass('is-favorite');
                            button.html('❤️');
                            showToast(response.message || 'Добавлено в избранное');
                        } else if (response.status === 'removed') {
                            button.removeClass('is-favorite');
                            button.html('🤍');
                            showToast(response.message || 'Удалено из избранного');
                        }
                    },
                    error: function(xhr) {
                        console.log('Error:', xhr);
                        
                        if (xhr.status === 400 && xhr.responseJSON?.message === 'Already in favorites') {
                            showToast('⭐ Эта программа уже добавлена в избранное');
                        } else if (xhr.status === 404) {
                            showToast('Программа не найдена');
                        } else if (xhr.status === 422) {
                            showToast('Пожалуйста, войдите в аккаунт');
                        } else {
                            showToast('Произошла ошибка. Попробуйте позже.');
                        }
                    }
                });
            });
            
            function showToast(message) {
                var toast = $('<div class="toast-message">' + message + '</div>');
                $('body').append(toast);
                setTimeout(function() {
                    toast.remove();
                }, 2000);
            }
        });
    </script>

    <!-- ПОДВАЛ -->
<footer class="footer" style="background: #323265; color: white; padding: 40px 0; margin-top: 60px;">
    <div class="container">
        <div style="display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 20px;">
            
            <!-- Логотип -->
            <div class="logo">
                <a href="{{ url('/') }}">
                    <img src="{{ asset('images/logo.png') }}" alt="Лого" style="width: 188px; height: auto;">
                </a>
            </div>
            
            <!-- Навигация подвала (как в шапке, но без профиля) -->
            <nav style="display: flex; flex-wrap: wrap; gap: 25px;">
                <a href="{{ url('/') }}" style="color: white; text-decoration: none; font-size: 16px;">Главная</a>
                
                @auth
                    <a href="{{ route('questionnaire.step') }}" style="color: white; text-decoration: none; font-size: 16px;">Анкетирование</a>
                @else
                    <a href="{{ route('register') }}" style="color: white; text-decoration: none; font-size: 16px;">Анкетирование</a>
                @endauth
                
                <a href="{{ route('universities.index') }}" style="color: white; text-decoration: none; font-size: 16px;">Рейтинг вузов</a>
                <a href="{{ route('programs.index') }}" style="color: white; text-decoration: none; font-size: 16px;">Специальности</a>
                
                @auth
                    <a href="{{ route('favorites.index') }}" style="color: white; text-decoration: none; font-size: 16px;">Избранное</a>
                @endauth
            </nav>
            
            <!-- Копирайт -->
            <div style="color: #B6C4EB; font-size: 14px;">
                © {{ date('Y') }} Путь В Вуз.ру
            </div>
            
        </div>
    </div>
</footer>
</body>
</html>