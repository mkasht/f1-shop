@extends('layouts.app')

@section('title', 'Вход')

@section('content')
<div style="max-width: 400px; margin: 0 auto; background: #fff; padding: 20px; border: 1px solid #ddd;">
    <h2>Вход</h2>
    
    @if(session('error'))
        <div style="background: #f8d7da; color: #721c24; padding: 10px; margin-bottom: 15px; border: 1px solid #f5c6cb;">
            {{ session('error') }}
        </div>
    @endif
    
    <form method="POST" action="{{ route('login') }}">
        @csrf
        
        <div style="margin-bottom: 15px;">
            <label>Email</label>
            <input type="email" name="email" value="{{ old('email') }}" required 
                   style="width: 100%; padding: 8px; margin-top: 5px;">
            @error('email')
                <div style="color: red; font-size: 13px;">{{ $message }}</div>
            @enderror
        </div>
        
        <div style="margin-bottom: 15px;">
            <label>Пароль</label>
            <input type="password" name="password" required 
                   style="width: 100%; padding: 8px; margin-top: 5px;">
            @error('password')
                <div style="color: red; font-size: 13px;">{{ $message }}</div>
            @enderror
        </div>
        
        <div style="margin-bottom: 15px;">
            <label>
                <input type="checkbox" name="remember"> Запомнить меня
            </label>
        </div>
        
        <button type="submit" class="btn">Войти</button>
    </form>
    
    <p style="margin-top: 15px;">
        Нет аккаунта? <a href="{{ route('register') }}">Зарегистрироваться</a>
    </p>
</div>
@endsection