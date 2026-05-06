@extends('layouts.app')

@section('title', 'Админ-панель')

@section('content')
<div class="admin-panel">
    <h1 class="admin-title">Админ-панель</h1>
    
    <!-- Жанры -->
    <div class="admin-section">
        <h2 class="admin-section-title">Жанры</h2>
        
        <form action="{{ route('admin.genre.add') }}" method="POST" class="admin-form-inline">
            @csrf
            <input type="text" name="nameCategory" placeholder="Название жанра" class="form-input" required>
            <button type="submit" class="btn btn-primary">Добавить жанр</button>
        </form>
        
        @if($categories->count() > 0)
            <ul class="admin-list">
                @foreach($categories as $genre)
                    <li class="admin-list-item">
                        <span>{{ $genre->name }}</span>
                        <form action="{{ route('admin.genre.delete', $genre->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-delete" onclick="return confirm('Удалить жанр?')">×</button>
                        </form>
                    </li>
                @endforeach
            </ul>
        @endif
    </div>
    
    <!-- Добавить фильм -->
    <div class="admin-section">
        <h2 class="admin-section-title">Добавить фильм</h2>
        
        <form action="{{ route('admin.movie.add') }}" method="POST" enctype="multipart/form-data" class="admin-form">
            @csrf
            
            <div class="form-group">
                <label class="form-label">Название фильма</label>
                <input type="text" name="name" class="form-input" placeholder="Название фильма" required>
            </div>
            
            <div class="form-group">
                <label class="form-label">Описание</label>
                <textarea name="description" class="form-input" rows="4" placeholder="Описание"></textarea>
            </div>
            
            <div class="form-group">
                <label class="form-label">Выберите жанр</label>
                <select name="category_id" class="form-input" required>
                    <option value="">Выберите жанр</option>
                    @foreach($categories as $genre)
                        <option value="{{ $genre->id }}">{{ $genre->name }}</option>
                    @endforeach
                </select>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Длительность (мин)</label>
                    <input type="number" name="duration" class="form-input" placeholder="Длительность">
                </div>
                
                <div class="form-group">
                    <label class="form-label">Год</label>
                    <input type="number" name="year" class="form-input" placeholder="Год">
                </div>
                
                <div class="form-group">
                    <label class="form-label">Рейтинг</label>
                    <input type="number" step="0.1" name="rating" class="form-input" placeholder="Рейтинг">
                </div>
            </div>
            
            <div class="form-group">
                <label class="form-label">Постер</label>
                <input type="file" name="image" class="form-input" accept="image/*" required>
            </div>
            
            <button type="submit" class="btn btn-primary btn-large">Добавить фильм</button>
        </form>
    </div>
    
    <!-- Список фильмов с удалением -->
    @if($products->count() > 0)
    <div class="admin-section">
        <h2 class="admin-section-title">Фильмы</h2>
        <div class="admin-table-wrapper">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Название</th>
                        <th>Жанр</th>
                        <th>Год</th>
                        <th>Действия</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($products as $movie)
                    <tr>
                        <td>{{ $movie->title }}</td>
                        <td>{{ $movie->genres->pluck('name')->join(', ') }}</td>
                        <td>{{ $movie->year }}</td>
                        <td>
                            <form action="{{ route('admin.movie.delete', $movie->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-small" onclick="return confirm('Удалить фильм?')">Удалить</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif
    
    <!-- Добавить зал -->
    <div class="admin-section">
        <h2 class="admin-section-title">Добавить зал</h2>
        
        <form action="{{ route('admin.hall.add') }}" method="POST" class="admin-form">
            @csrf
            
            <div class="form-group">
                <label class="form-label">Название зала</label>
                <input type="text" name="hall_name" class="form-input" placeholder="Название зала" required>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Количество рядов</label>
                    <input type="number" name="rows" class="form-input" placeholder="Рядов" required>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Мест в ряду</label>
                    <input type="number" name="seats_per_row" class="form-input" placeholder="Мест в ряду" required>
                </div>
            </div>
            
            <button type="submit" class="btn btn-primary btn-large">Создать зал</button>
        </form>
    </div>
    
    <!-- Список залов с удалением -->
    @if($halls->count() > 0)
    <div class="admin-section">
        <h2 class="admin-section-title">Залы</h2>
        <div class="admin-table-wrapper">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Название</th>
                        <th>Рядов</th>
                        <th>Мест</th>
                        <th>Действия</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($halls as $hall)
                    <tr>
                        <td>{{ $hall->name }}</td>
                        <td>{{ $hall->rows }}</td>
                        <td>{{ $hall->seats_per_row }}</td>
                        <td>
                            <form action="{{ route('admin.hall.delete', $hall->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-small" onclick="return confirm('Удалить зал?')">Удалить</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif
    
    <!-- Добавить сеанс -->
    <div class="admin-section">
        <h2 class="admin-section-title">Добавить сеанс</h2>
        
        <form action="{{ route('admin.session.add') }}" method="POST" class="admin-form">
            @csrf
            
            <div class="form-group">
                <label class="form-label">Фильм</label>
                <select name="movie_id" class="form-input" required>
                    <option value="">Выберите фильм</option>
                    @foreach($products as $movie)
                        <option value="{{ $movie->id }}">{{ $movie->title }}</option>
                    @endforeach
                </select>
            </div>
            
            <div class="form-group">
                <label class="form-label">Зал</label>
                <select name="hall_id" class="form-input" required>
                    <option value="">Выберите зал</option>
                    @foreach($halls as $hall)
                        <option value="{{ $hall->id }}">{{ $hall->name }}</option>
                    @endforeach
                </select>
            </div>
            
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label">Дата и время</label>
                    <input type="datetime-local" name="start_time" class="form-input" required>
                </div>
                
                <div class="form-group">
                    <label class="form-label">Цена (₽)</label>
                    <input type="number" name="price" class="form-input" placeholder="Цена" required>
                </div>
            </div>
            
            <button type="submit" class="btn btn-primary btn-large">Добавить сеанс</button>
        </form>
    </div>
    
    <!-- Список сеансов с удалением -->
    @if($sessions->count() > 0)
    <div class="admin-section">
        <h2 class="admin-section-title">Сеансы</h2>
        <div class="admin-table-wrapper">
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>Фильм</th>
                        <th>Зал</th>
                        <th>Время</th>
                        <th>Цена</th>
                        <th>Действия</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($sessions as $session)
                    <tr>
                        <td>{{ $session->movie->title }}</td>
                        <td>{{ $session->hall->name }}</td>
                        <td>{{ $session->start_time->format('d.m.Y H:i') }}</td>
                        <td>{{ number_format($session->price, 0, '.', ' ') }} ₽</td>
                        <td>
                            <form action="{{ route('admin.session.delete', $session->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-small" onclick="return confirm('Удалить сеанс?')">Удалить</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    @endif
</div>
@endsection