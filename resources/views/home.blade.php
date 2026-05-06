@extends('layouts.app')

@section('title', 'Главная')

@section('content')
<!-- HERO Секция со слайдером (НА ВСЮ ШИРИНУ) -->
<div class="hero-slider">
    <div class="hero-slide active" style="background-image: url('{{ asset('assets/img/sliders/slider1.jpg') }}');">
        <div class="hero-overlay"></div>
        <div class="hero-content-wrapper">
            <h1>Добро пожаловать в RB CINEMA</h1>
            <p>Лучшие фильмы и комфортные залы ждут вас!</p>
            <div class="hero-buttons">
                <a href="{{ route('catalog') }}" class="btn-hero btn-hero-primary">Смотреть фильмы</a>
            </div>
        </div>
    </div>
    
    @for($i = 2; $i <= 8; $i++)
    <div class="hero-slide" style="background-image: url('{{ asset('assets/img/sliders/slider' . $i . '.jpg') }}');">
        <div class="hero-overlay"></div>
        <div class="hero-content-wrapper">
            <h1>RB CINEMA</h1>
            <p>Лучшие фильмы и комфортные залы ждут вас!</p>
            <div class="hero-buttons">
                <a href="{{ route('catalog') }}" class="btn-hero btn-hero-primary">Смотреть фильмы</a>
            </div>
        </div>
    </div>
    @endfor
    
    <!-- Стрелки -->
    <button class="slider-arrow prev" onclick="changeSlide(-1)">❮</button>
    <button class="slider-arrow next" onclick="changeSlide(1)">❯</button>
</div>

<!-- Секция с фильмами -->
<div class="section">
    <div class="container">
        <h2 class="section-title" style="margin-top: 30px; margin-bottom: 30px;">Сейчас в кино</h2>
        
        @if($array->count() > 0)
            <div class="movies-grid">
                @foreach($array as $movie)
                    <!-- Вся карточка - это ссылка -->
                    <a href="{{ route('cart', $movie->id) }}" class="movie-card-link">
                        <div class="movie-card">
                            <div class="movie-card-poster">
                                <img src="{{ asset($movie->image) }}" alt="{{ $movie->name }}">
                            </div>
                            <div class="movie-card-info">
                                <h3 class="movie-card-title">{{ $movie->name }}</h3>
                                <p class="movie-card-genre">
                                    @if($movie->genres->isNotEmpty())
                                        {{ $movie->genres->pluck('name')->join(', ') }}
                                    @endif
                                </p>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        @endif
    </div>
</div>

<script>
let currentSlide = 0;
const slides = document.querySelectorAll('.hero-slide');
const totalSlides = slides.length;

function changeSlide(direction) {
    slides[currentSlide].classList.remove('active');
    currentSlide = (currentSlide + direction + totalSlides) % totalSlides;
    slides[currentSlide].classList.add('active');
}

setInterval(() => {
    changeSlide(1);
}, 5000);
</script>
@endsection