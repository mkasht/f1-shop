@extends('layouts.app')

@section('title', 'Каталог фильмов')

@section('content')
<h1 style="margin-bottom: 1.5rem; ">Все фильмы</h1>

<!-- Фильтры -->
<div style="background: rgba(58, 58, 58, 0.1); padding: 1.5rem; border-radius: 10px; margin-bottom: 2rem;">
    <form method="GET" action="{{ route('catalog') }}" style="display: flex; gap: 1rem; flex-wrap: wrap;">
        <select name="category_id" style="padding: 0.75rem; border-radius: 5px; border: none; flex: 1; min-width: 200px;background: #d6d6d6;">
            <option value="all">Все жанры</option>
            @foreach($categories as $category)
                <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                    {{ $category->name }}
                </option>
            @endforeach
        </select>
        
        <select name="filtr" style="padding: 0.75rem; border-radius: 5px; border: none; flex: 1; min-width: 200px; background: #d6d6d6;">
            <option value="">Сортировка</option>
            <option value="nameFiltr" {{ request('filtr') == 'nameFiltr' ? 'selected' : '' }}>По названию</option>
            <option value="costFiltr" {{ request('filtr') == 'costFiltr' ? 'selected' : '' }}>По рейтингу</option>
        </select>
        
        <button type="submit" class="btn btn-primary">Применить</button>
    </form>
</div>

@if($array->count() > 0)
    <div class="movies-grid">
        @foreach($array as $movie)
            <a href="{{ route('cart', $movie->id) }}" class="movie-card-link">
                <div class="movie-card">
                    <img src="{{ asset($movie->poster ?? $movie->image) }}" alt="{{ $movie->title ?? $movie->name }}" class="movie-poster">
                    <div class="movie-info">
                        <h3 class="movie-title">{{ $movie->title ?? $movie->name }}</h3>
                        @if($movie->genres && $movie->genres->count() > 0)
                            <p style="color: #888; font-size: 0.9rem; margin-top: 0.5rem;">
                                {{ $movie->genres->pluck('name')->join(', ') }}
                            </p>
                        @endif
                    </div>
                </div>
            </a>
        @endforeach
    </div>
@else
    <div style="text-align: center; padding: 3rem;">
        <p style="color: #888; font-size: 1.2rem;">Фильмы не найдены</p>
    </div>
@endif
@endsection