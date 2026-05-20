<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Админ-панель - Поступление.ру')</title>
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
            padding-top: 80px;
        }
        
        .header {
            background: #323265;
            color: white;
            padding: 0.5rem 0;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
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
            font-size: 13px;
            display: inline-flex;
            align-items: center;
            line-height: 1;
            margin-top: -5px;
        }
        
        .nav a.profile-link {
            margin-top: 0;
        }
        
        .profile-icon {
            display: block;
            margin-top: 5px;
        }
        
        .nav a:hover {
            opacity: 0.8;
        }
        
        .main {
            min-height: calc(100vh - 200px);
            padding: 0 0 40px 0;
        }
        
        .footer {
            background-color: #2d3748;
            color: #a0aec0;
            text-align: center;
            padding: 20px 0;
            margin-top: 40px;
        }
        
        .card {
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
            padding: 20px;
            transition: transform 0.2s, box-shadow 0.2s;
        }
        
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
        
        .btn-danger {
            background-color: #dc3545;
            color: white;
        }
        
        .btn-success {
            background-color: #28a745;
            color: white;
        }
        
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
        
        .grid {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 24px;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
        }
        
        th, td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }
        
        th {
            background: #f5f7fa;
        }
        
        .text-center {
            text-align: center;
        }
    </style>
</head>
<body>
    <header class="header">
        <div class="container">
            <div class="header-content">
                <div class="logo">
                    <a href="{{ route('admin.dashboard') }}"><img src="{{ asset('images/logo.png') }}" alt="Лого" style="width: 188px; height: 66px;"></a>
                </div>
                <nav class="nav">
                    <a href="{{ route('admin.dashboard') }}">Главная</a>
                    <a href="{{ route('admin.universities.index') }}">Управление вузами</a>
                    <a href="{{ route('admin.programs.index') }}">Управление программами</a>
                    
                    <a href="{{ route('admin.profile') }}" class="profile-link">
                        <img src="{{ asset('images/profile-icon.png') }}" alt="Профиль" style="width: 41px; height: 37px;" class="profile-icon">
                    </a>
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
            
            @yield('content')
        </div>
    </main>
    
    <footer class="footer">
        <div class="container">
            <p>© {{ date('Y') }} Путь в вуз - Админ-панель</p>
        </div>
    </footer>
</body>
</html>