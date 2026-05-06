@extends('layouts.app')

@section('title', 'Регистрация')

@section('content')
<div style="max-width: 400px; margin: 0 auto; background: #fff; padding: 20px; border: 1px solid #ddd;">
    <h2>Регистрация</h2>
    
    <form method="POST" action="{{ route('register') }}">
        @csrf
        
        <div style="margin-bottom: 15px;">
            <label>Имя</label>
            <input type="text" name="name" value="{{ old('name') }}" required 
                   style="width: 100%; padding: 8px; margin-top: 5px;">
            @error('name')
                <div style="color: red; font-size: 13px;">{{ $message }}</div>
            @enderror
        </div>
        
        <div style="margin-bottom: 15px;">
            <label>Фамилия</label>
            <input type="text" name="surname" value="{{ old('surname') }}" required 
                   style="width: 100%; padding: 8px; margin-top: 5px;">
            @error('surname')
                <div style="color: red; font-size: 13px;">{{ $message }}</div>
            @enderror
        </div>
        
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
            <label>Подтвердите пароль</label>
            <input type="password" name="password_confirmation" required 
                   style="width: 100%; padding: 8px; margin-top: 5px;">
        </div>
        
        <button type="submit" class="btn">Зарегистрироваться</button>
    </form>
    
    <p style="margin-top: 15px;">
        Уже есть аккаунт? <a href="{{ route('login') }}">Войти</a>
    </p>
</div>
@endsection