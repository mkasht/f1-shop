@extends('layouts.app')

@section('content')
<div class="container mb-3">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card filter-card border-0 shadow-sm rounded-3">
                <div class="card-header text-white py-2 text-center">
                    <h3 class="mb-0 fs-5 fw-bold">🛒 Фильтр</h3>
                </div>
                <div class="card-body py-3 px-3">
                    <form method="get" action="{{ route('catalog') }}" class="row g-3">
                        <div class="col-md-4">
                            <label for="filtr" class="form-label fw-bold small">Упорядочить</label>
                            <select class="form-select form-select-sm" id="filtr" name="filtr">
                                <option value="nameFiltr">По наименованию</option>
                                <option value="costFiltr">По цене</option>
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label for="category_id" class="form-label fw-bold small">Категории</label>
                            <select class="form-select form-select-sm" id="category_id" name="category_id">
                                <option value="all">Все категории</option>
                                @foreach($categories as $a)
                                    <option value="{{ $a->category_id }}">{{ $a->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="bi bi-filter me-2"></i>Применить
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show mt-3" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Товары -->
    <div class="row justify-content-center mt-4">
        @foreach($array as $a)
            <div class="col-md-4 col-lg-3 mb-4">
                <div class="card h-100 shadow-sm">
                    <img src="{{ $a->image }}" class="card-img-top" alt="{{ $a->name }}" style="height: 200px; object-fit: cover;">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">{{ $a->name }}</h5>
                        <p class="card-text fw-bold text-primary">{{ number_format($a->cost, 0, '', ' ') }} ₽</p>
                        <div class="mt-auto d-flex gap-2">
                            <a href="{{ route('cart', ['id' => $a->id_products]) }}" class="btn btn-outline-secondary btn-sm">
                                Подробнее
                            </a>
                            <form action="{{ route('basket.add', $a->id_products) }}" method="POST" class="flex-fill">
                                @csrf
                                <button type="submit" class="btn btn-primary btn-sm w-100">
                                    В корзину
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
