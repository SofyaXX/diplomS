@extends('layouts.app')

@section('title', 'Вход')

@section('content')
<div style="min-height: calc(100vh - 200px); display: flex; align-items: center; justify-content: center; padding: 40px 20px;">
    <div style="max-width: 440px; width: 100%; background: white; border-radius: 32px; box-shadow: 0 10px 40px rgba(0,0,0,0.1); overflow: hidden;">
        
        <!-- Шапка формы -->
        <div style="background: linear-gradient(135deg, #323265 0%, #1a1a4e 100%); padding: 20px; text-align: center;">
            <img src="{{ asset('images/logo.png') }}" alt="Лого" style="width: 190px; height: 70px;">
        </div>
        
        <!-- Форма -->
        <div style="padding: 30px;">
            <form method="POST" action="{{ route('login') }}">
                @csrf
                
                <!-- Session Status -->
                @if(session('status'))
                    <div style="background: #d4edda; color: #155724; padding: 12px; border-radius: 12px; margin-bottom: 20px;">
                        {{ session('status') }}
                    </div>
                @endif
                
                <!-- Email Address -->
                <div style="margin-bottom: 20px;">
                    <label style="display: block; color: #323265; font-weight: 500; margin-bottom: 8px;">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" required autofocus style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 12px;">
                    @error('email') <small style="color: #E31E25; margin-top: 5px; display: block;">{{ $message }}</small> @enderror
                </div>
                
                <!-- Password -->
                <div style="margin-bottom: 20px;">
                    <label style="display: block; color: #323265; font-weight: 500; margin-bottom: 8px;">Пароль</label>
                    <input type="password" name="password" required style="width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 12px;">
                    @error('password') <small style="color: #E31E25; margin-top: 5px; display: block;">{{ $message }}</small> @enderror
                </div>
                
               
                
                <div style="display: flex; justify-content: space-between; align-items: center; gap: 15px;">
                
                    <button type="submit" style="flex: 1; padding: 14px; background: #E31E25; border: none; border-radius: 25px; color: white; font-weight: 600; font-size: 16px; cursor: pointer;">Войти</button>
                </div>
                
                <div style="text-align: center; margin-top: 20px;">
                    <a href="{{ route('register') }}" style="color: #E31E25; text-decoration: none;">Нет аккаунта? Зарегистрироваться</a>
                </div>
            </form>
        </div>
        
    </div>
</div>
@endsection