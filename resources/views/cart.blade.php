@extends('layouts.app')

@section('content')
<div class="cart-section">
    <div class="container py-4">
        <h1 class="text-center mb-5">КАРТОЧКА ТОВАРА</h1>

        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show" role="alert">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <div class="row justify-content-center">
            <div class="col-md-6 col-lg-4">
                <div class="card shadow-sm">
                    <img src="../{{ $cart->image }}" class="card-img-top" alt="{{ $cart->name }}"
                         style="height: 280px; object-fit: cover;">
                    <div class="card-body">
                        <h5 class="card-title fw-bold">{{ $cart->name }}</h5>
                        <p class="card-text fs-5 text-primary fw-bold">{{ number_format($cart->cost, 0, '', ' ') }} ₽</p>

                        <form action="{{ route('basket.add', $cart->id_products) }}" method="POST">
                            @csrf
                            <button type="submit" class="btn btn-primary w-100 py-2">
                                🛒 Добавить в корзину
                            </button>
                        </form>

                        <a href="{{ route('catalog') }}" class="btn btn-outline-secondary w-100 mt-2">
                            ← Назад в каталог
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
