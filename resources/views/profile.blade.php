@extends('layouts.app')

@section('title', 'Мой профиль')

@section('content')
<div class="profile-page">
    <div class="container">
        <h1 class="page-title">Мой профиль</h1>
        
        <div class="profile-grid">
            <!-- Информация о пользователе -->
            <div class="profile-card">
                <h2 class="profile-card-title">Личные данные</h2>
                
                <form action="{{ route('profile.update') }}" method="POST" class="profile-form">
                    @csrf
                    @method('PUT')
                    
                    <div class="form-row">
                        <div class="form-group">
                            <label class="form-label">Имя</label>
                            <input type="text" name="name" class="form-input" value="{{ old('name', $user->name) }}" required>
                        </div>
                        
                        <div class="form-group">
                            <label class="form-label">Фамилия</label>
                            <input type="text" name="surname" class="form-input" value="{{ old('surname', $user->surname) }}" required>
                        </div>
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Отчество</label>
                        <input type="text" name="patronymic" class="form-input" value="{{ old('patronymic', $user->patronymic) }}">
                    </div>
                    
                    <div class="form-group">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" class="form-input" value="{{ old('email', $user->email) }}" required>
                    </div>
                    
                    <button type="submit" class="btn btn-primary">Сохранить изменения</button>
                </form>
            </div>
            
            <!-- Мои билеты -->
            <div class="profile-card">
                <h2 class="profile-card-title">Мои билеты</h2>
                
                @if($bookings->count() > 0)
                    <div class="bookings-list">
                        @foreach($bookings as $booking)
                            <div class="booking-card {{ $booking->status }}">
                                <div class="booking-header">
                                    <h3 class="booking-movie">{{ $booking->session->movie->title }}</h3>
                                    <span class="booking-status status-{{ $booking->status }}">
                                        {{ $booking->status === 'pending' ? 'Ожидает' : ($booking->status === 'confirmed' ? 'Подтверждён' : 'Отменён') }}
                                    </span>
                                </div>
                                
                                <div class="booking-details">
                                    <div class="booking-detail">
                                        <span class="detail-label">Зал:</span>
                                        <span class="detail-value">{{ $booking->session->hall->name }}</span>
                                    </div>
                                    <div class="booking-detail">
                                        <span class="detail-label">Дата:</span>
                                        <span class="detail-value">{{ $booking->session->start_time->format('d.m.Y') }}</span>
                                    </div>
                                    <div class="booking-detail">
                                        <span class="detail-label">Время:</span>
                                        <span class="detail-value">{{ $booking->session->start_time->format('H:i') }}</span>
                                    </div>
                                    <div class="booking-detail">
                                        <span class="detail-label">Места:</span>
                                        <span class="detail-value">
                                            @foreach($booking->seats as $seat)
                                                {{ $seat->row }} ряд, {{ $seat->number }} место@unless($loop->last), @endunless
                                            @endforeach
                                        </span>
                                    </div>
                                    <div class="booking-detail">
                                        <span class="detail-label">Сумма:</span>
                                        <span class="detail-value price">{{ number_format($booking->total_price, 0, '.', ' ') }} ₽</span>
                                    </div>
                                </div>
                                
                                @if($booking->status === 'confirmed')
                                    <div class="booking-actions">
                                        <button class="btn btn-secondary btn-small" onclick="alert('Функция отмены будет доступна позже')">Отменить бронь</button>
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="no-bookings">
                        <p>У вас пока нет забронированных билетов</p>
                        <a href="{{ route('catalog') }}" class="btn btn-primary">Выбрать фильм</a>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection