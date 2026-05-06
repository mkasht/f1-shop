@extends('layouts.app')

@section('title', 'О нас')

@section('content')
<div class="about-page">
    <!-- Секция "О нас" -->
    <section class="about-section">
        <div class="container">
            <h1 class="about-title">О нас</h1>
            <div class="about-content">
                <p class="about-text">
                    RB CINEMA — это премиум кинотеатр, где каждый гость может насладиться просмотром фильмов 
                    в максимально комфортной обстановке. Мы предлагаем роскошные залы с лучшими системами 
                    звука и изображения, удобные кресла с регулировкой наклона, а также безупречный сервис. 
                    У нас вы сможете не только посмотреть новинки кино, но и отлично отдохнуть в нашей зоне 
                    комфорта с напитками и закусками.
                </p>
            </div>
        </div>
    </section>

    <!-- Секция "Наш зал" -->
    <section class="hall-section">
        <div class="container">
            <h2 class="hall-title">Наш зал</h2>
            <p class="hall-subtitle">Погрузитесь в атмосферу нашего кинотеатра</p>
            
            <div class="panorama-wrapper">
                <div class="swiper main-slider">
                    <iframe 
                        src="https://fxphoto.ru/spherical/mirage_lightchange/" 
                        frameborder="0" 
                        scrolling="yes" 
                        seamless="seamless" 
                        style="display:block; width:100%; height:100%; border:none;"
                        allowfullscreen>
                    </iframe>
                </div>
            </div>
        </div>
    </section>
</div>
@endsection