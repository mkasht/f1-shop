@extends('layouts.app')

@section('title', $movie->title)

@section('content')
<div class="movie-detail">
    <!-- Основная информация о фильме -->
    <div class="movie-header">
        <div class="movie-poster-section">
            @if($movie->poster)
                <img src="{{ asset($movie->poster) }}" alt="{{ $movie->title }}" class="movie-detail-poster">
            @endif
        </div>
        
        <div class="movie-info-section">
            <h1 class="movie-detail-title">{{ $movie->title }}</h1>
            
            <div class="movie-meta-list">
                @if($movie->description)
                    <div class="movie-meta-item">
                        <span class="meta-label">Описание:</span>
                        <span class="meta-value">{{ $movie->description }}</span>
                    </div>
                @endif
                
                @if($movie->duration)
                    <div class="movie-meta-item">
                        <span class="meta-label">Длительность:</span>
                        <span class="meta-value">{{ $movie->duration }} мин.</span>
                    </div>
                @endif
                
                @if($movie->year)
                    <div class="movie-meta-item">
                        <span class="meta-label">Год:</span>
                        <span class="meta-value">{{ $movie->year }}</span>
                    </div>
                @endif
                
                @if($movie->rating)
                    <div class="movie-meta-item">
                        <span class="meta-label">Рейтинг:</span>
                        <span class="meta-value">★ {{ $movie->rating }}</span>
                    </div>
                @endif
                
                @if($movie->genres && $movie->genres->count() > 0)
                    <div class="movie-meta-item">
                        <span class="meta-label">Жанр:</span>
                        <span class="meta-value">{{ $movie->genres->pluck('name')->join(', ') }}</span>
                    </div>
                @endif
            </div>
        </div>
    </div>
    
    <!-- Сеансы -->
    <div class="sessions-section">
        <h2 class="section-title">Сеансы</h2>
        
        @if($movie->sessions && $movie->sessions->count() > 0)
            <div class="sessions-grid">
                @foreach($movie->sessions as $session)
                    <div class="session-card">
                        <div class="session-info">
                            <p class="session-hall"><strong>Зал:</strong> {{ $session->hall->name }}</p>
                            <p class="session-time"><strong>Время:</strong> {{ $session->start_time->format('d.m.Y H:i') }}</p>
                            <p class="session-price"><strong>Цена:</strong> {{ number_format($session->price, 2, '.', ' ') }} ₽</p>
                        </div>
                        <a href="{{ route('checkout', $session->id) }}" class="btn-session">Выбрать места</a>
                    </div>
                @endforeach
            </div>
        @else
            <p class="no-sessions">Сеансы на этот фильм пока не запланированы.</p>
        @endif
    </div>
    
    <div class="back-link">
        <a href="{{ route('catalog') }}">← Назад к каталогу</a>
    </div>
</div>
@endsection