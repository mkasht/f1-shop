@extends('layouts.app')

@section('content')
<!-- Карусель -->
@if($array->count() > 0)
<div class="container-fluid p-0">
    <div id="carouselExampleDark" class="carousel carousel-dark slide" data-bs-ride="carousel">
        <div class="carousel-inner">
            @foreach($array as $index => $item)
                <div class="carousel-item {{ $index === 0 ? 'active' : '' }}" data-bs-interval="5000">
                    <img src="{{ $item->image }}" class="d-block w-100" alt="{{ $item->name }}">
                    <div class="carousel-caption d-none d-md-block">
                        <h2>F1 STORE</h2>
                    </div>
                </div>
            @endforeach
        </div>
        @if($array->count() > 1)
            <button class="carousel-control-prev" type="button" data-bs-target="#carouselExampleDark" data-bs-slide="prev">
                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Previous</span>
            </button>
            <button class="carousel-control-next" type="button" data-bs-target="#carouselExampleDark" data-bs-slide="next">
                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                <span class="visually-hidden">Next</span>
            </button>
        @endif
    </div>
</div>
@endif

<!-- Секция О нас -->
<section class="about-section">
    <div class="container">
        <h2>О НАС</h2>
        <p>
            <strong>F1 STORE</strong> - бренд, создающий стильную одежду для истинных фанатов автоспорта. 
            В нашем ассортименте представлены эксклюзивные футболки и кофты, вдохновленные эстетикой 
            «Формулы-1» и скоростью.
        </p>
        <p>
            Мы стремимся предоставлять товары высочайшего качества, используя только премиальные материалы 
            для комфортной повседневной носки. Наша команда дизайнеров тщательно прорабатывает каждый 
            принт и лекало, чтобы вы могли выразить свою страсть к гонкам через современный и качественный мерч.
        </p>
    </div>
</section>
@endsection