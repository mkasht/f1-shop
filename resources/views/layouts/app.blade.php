<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'RB CINEMA')</title>
    <link rel="stylesheet" href="{{ asset('assets/css/app.css') }}">
</head>
<body>
    <!-- Навигация -->
    <nav class="navbar">
        <div class="container navbar-content">
            <div class="navbar-logo">
                <a href="{{ route('index') }}">
                    <img src="{{ asset('assets/img/logo.png') }}" alt="RB CINEMA">
                </a>
            </div>
            
            <<ul class="navbar-menu">
                <li><a href="{{ route('index') }}">Главная</a></li>
                <li><a href="{{ route('catalog') }}">Фильмы</a></li>
                <li><a href="{{ route('about') }}">О нас</a></li>
                @auth
                    @if(Auth::user()->role === 'admin')
                        <li><a href="{{ route('admin.index') }}">Админ-панель</a></li>
                    @endif
                @endauth
            </ul>
            
            <div class="navbar-auth">
                @auth
                    <a href="{{ route('profile') }}">Личный кабинет</a>
                    <form action="{{ route('logout') }}" method="POST" style="display:inline;">
                        @csrf
                        <button style = "border-radius: 25px;" type="submit">Выйти</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="btn-login">Войти</a>
                    <a href="{{ route('register') }}" class="btn-register">Регистрация</a>
                @endauth
            </div>
        </div>
    </nav>

    <!-- Основной контент -->
    <main>
        <div class="container">
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            
            @if(session('error'))
                <div class="alert alert-error">{{ session('error') }}</div>
            @endif
            
            @yield('content')
        </div>
    </main>

    <!-- Футер -->
    <footer class="footer">
        <div class="container">
            <p>&copy; {{ date('Y') }} RB CINEMA. Все права защищены.</p>
        </div>
    </footer>
</body>
</html>