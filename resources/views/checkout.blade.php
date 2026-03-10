@extends('layouts.app')

@section('content')
<div class="container py-4">
    <h2 class="mb-4 fw-bold">Оформление заказа</h2>

    @if(session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="row g-4">
        <div class="col-lg-7">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5 class="fw-bold mb-3">Данные покупателя</h5>
                    <div class="mb-2 text-muted">
                        <div><strong>Имя:</strong> {{ $user->name }} {{ $user->surname }}</div>
                        <div><strong>Email:</strong> {{ $user->email }}</div>
                    </div>
                    <a href="{{ route('profile') }}" class="btn btn-link p-0 small">Изменить данные</a>

                    <hr>

                    <h5 class="fw-bold mb-3">Состав заказа</h5>
                    @foreach($cart as $item)
                    <div class="d-flex justify-content-between mb-2">
                        <span>{{ $item['name'] }} × {{ $item['quantity'] }}</span>
                        <span class="fw-semibold">{{ number_format($item['cost'] * $item['quantity'], 0, '', ' ') }} ₽</span>
                    </div>
                    @endforeach

                    <hr>
                    <div class="d-flex justify-content-between fw-bold fs-5">
                        <span>Итого:</span>
                        <span>{{ number_format($total, 0, '', ' ') }} ₽</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-lg-5">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h5 class="fw-bold mb-3">Оплата</h5>

                    <div class="border rounded p-3 mb-3 d-flex align-items-center gap-2" style="background:#f9f9f9;">
                        <img src="https://yookassa.ru/files/common/yookassa-logo.svg"
                             alt="ЮКасса" style="height: 24px;">
                        <span class="small text-muted">Безопасная оплата через ЮКасса</span>
                    </div>

                    <p class="text-muted small mb-3">
                        После нажатия кнопки вы будете перенаправлены на страницу оплаты.
                        Поддерживаются карты Visa, Mastercard, МИР, а также СБП.
                    </p>

                    <form action="{{ route('order.store') }}" method="POST">
                        @csrf
                        <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold">
                            Оплатить {{ number_format($total, 0, '', ' ') }} ₽
                        </button>
                    </form>

                    <a href="{{ route('basket.index') }}" class="btn btn-outline-secondary w-100 mt-2">
                        ← Вернуться в корзину
                    </a>
                </div>
            </div>

            <div class="mt-3 text-muted small text-center">
                🔒 Данные карты защищены стандартом PCI DSS
            </div>
        </div>
    </div>
</div>
@endsection
