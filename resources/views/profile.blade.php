@extends('layouts.app')

@section('content')
<div class="profile-wrapper">
    <div class="profile-card">
        <div class="profile-header">
            <span>👤</span>
            <span>Мой профиль</span>
        </div>

        <div class="profile-body">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <form method="POST" action="{{ route('profile.update') }}">
                @csrf
                @method('PUT')

                <div class="profile-field">
                    <label for="name" class="profile-label">Имя</label>
                    <input id="name" type="text" class="profile-input @error('name') is-invalid @enderror" 
                           name="name" value="{{ old('name', $user->name) }}" required autocomplete="name" autofocus>
                    @error('name')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <div class="profile-field">
                    <label for="surname" class="profile-label">Фамилия</label>
                    <input id="surname" type="text" class="profile-input @error('surname') is-invalid @enderror" 
                           name="surname" value="{{ old('surname', $user->surname) }}" required autocomplete="surname">
                    @error('surname')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <div class="profile-field">
                    <label for="patronymic" class="profile-label">Отчество</label>
                    <input id="patronymic" type="text" class="profile-input @error('patronymic') is-invalid @enderror" 
                           name="patronymic" value="{{ old('patronymic', $user->patronymic) }}" autocomplete="patronymic">
                    @error('patronymic')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <div class="profile-field">
                    <label for="login" class="profile-label">Логин</label>
                    <input id="login" type="text" class="profile-input" 
                           value="{{ $user->login }}" disabled>
                    <small class="hint-text">Логин нельзя изменить</small>
                </div>

                <div class="profile-field">
                    <label for="email" class="profile-label">Email</label>
                    <input id="email" type="email" class="profile-input @error('email') is-invalid @enderror" 
                           name="email" value="{{ old('email', $user->email) }}" required autocomplete="email">
                    @error('email')
                        <span class="invalid-feedback" role="alert">
                            <strong>{{ $message }}</strong>
                        </span>
                    @enderror
                </div>

                <div class="profile-field">
                    <label class="profile-label">Роль</label>
                    <input type="text" class="profile-input" 
                           value="{{ $user->role_id == 2 ? 'Администратор' : 'Пользователь' }}" disabled>
                </div>

                <div class="profile-actions">
                    <button type="submit" class="btn-save">
                        <span>💾</span>
                        <span>Сохранить изменения</span>
                    </button>
                    <a href="{{ url('/') }}" class="btn-cancel">
                        <span>←</span>
                        <span>На главную</span>
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection