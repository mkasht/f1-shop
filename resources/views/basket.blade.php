@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h2 class="mb-4 fw-bold">🛒 Корзина</h2>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(empty($cart))
        <div class="text-center py-5">
            <div style="font-size: 4rem;">🛒</div>
            <h4 class="mt-3 text-muted">Корзина пуста</h4>
            <a href="{{ route('catalog') }}" class="btn btn-primary mt-3">Перейти в каталог</a>
        </div>
    @else
        <div class="row g-4">
            <div class="col-lg-8">
                @foreach($cart as $id => $item)
                <div class="card mb-3 shadow-sm">
                    <div class="card-body">
                        <div class="row align-items-center g-3">
                            <div class="col-3 col-md-2">
                                <img src="{{ $item['image'] }}" alt="{{ $item['name'] }}"
                                     class="img-fluid rounded" style="max-height: 80px; object-fit: cover;">
                            </div>
                            <div class="col-9 col-md-4">
                                <h6 class="mb-1 fw-semibold">{{ $item['name'] }}</h6>
                                <span class="text-muted small">{{ number_format($item['cost'], 0, '', ' ') }} ₽ / шт.</span>
                            </div>
                            <div class="col-6 col-md-3">
                                <form action="{{ route('basket.update', $id) }}" method="POST" class="d-flex align-items-center gap-2">
                                    @csrf
                                    @method('PATCH')
                                    <button type="button" class="btn btn-outline-secondary btn-sm qty-btn" data-action="minus" data-input="qty-{{ $id }}">−</button>
                                    <input type="number" name="quantity" id="qty-{{ $id }}"
                                           value="{{ $item['quantity'] }}" min="1" max="99"
                                           class="form-control form-control-sm text-center"
                                           style="width: 60px;">
                                    <button type="button" class="btn btn-outline-secondary btn-sm qty-btn" data-action="plus" data-input="qty-{{ $id }}">+</button>
                                    <button type="submit" class="btn btn-outline-primary btn-sm">✓</button>
                                </form>
                            </div>
                            <div class="col-4 col-md-2 text-end">
                                <span class="fw-bold">{{ number_format($item['cost'] * $item['quantity'], 0, '', ' ') }} ₽</span>
                            </div>
                            <div class="col-2 col-md-1 text-end">
                                <form action="{{ route('basket.remove', $id) }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger btn-sm"
                                            onclick="return confirm('Удалить товар?')">✕</button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach

                <form action="{{ route('basket.clear') }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-outline-danger btn-sm"
                            onclick="return confirm('Очистить всю корзину?')">
                        🗑 Очистить корзину
                    </button>
                </form>
            </div>

            <div class="col-lg-4">
                <div class="card shadow-sm sticky-top" style="top: 20px;">
                    <div class="card-body">
                        <h5 class="card-title fw-bold mb-3">Итого</h5>

                        @foreach($cart as $item)
                        <div class="d-flex justify-content-between text-muted small mb-1">
                            <span>{{ $item['name'] }} × {{ $item['quantity'] }}</span>
                            <span>{{ number_format($item['cost'] * $item['quantity'], 0, '', ' ') }} ₽</span>
                        </div>
                        @endforeach

                        <hr>
                        <div class="d-flex justify-content-between fw-bold fs-5">
                            <span>К оплате:</span>
                            <span>{{ number_format($total, 0, '', ' ') }} ₽</span>
                        </div>

                        <a href="{{ route('checkout') }}" class="btn btn-primary w-100 mt-3 py-2 fw-semibold">
                            Оформить заказ →
                        </a>
                        <a href="{{ route('catalog') }}" class="btn btn-outline-secondary w-100 mt-2">
                            ← Продолжить покупки
                        </a>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>

<script>
document.querySelectorAll('.qty-btn').forEach(btn => {
    btn.addEventListener('click', () => {
        const input = document.getElementById(btn.dataset.input);
        let val = parseInt(input.value);
        if (btn.dataset.action === 'plus') input.value = Math.min(val + 1, 99);
        if (btn.dataset.action === 'minus') input.value = Math.max(val - 1, 1);
    });
});
</script>
@endsection
