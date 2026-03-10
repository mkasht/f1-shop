@extends('layouts.app')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-7">
            <div class="card shadow-sm text-center">
                <div class="card-body py-5">
                    @if($order->status === 'paid')
                        <div style="font-size: 4rem;">✅</div>
                        <h3 class="mt-3 fw-bold">Оплата прошла успешно!</h3>
                        <p class="text-muted">Заказ №{{ $order->id }} принят. Спасибо за покупку!</p>
                    @else
                        <div style="font-size: 4rem;">⏳</div>
                        <h3 class="mt-3 fw-bold">Заказ оформлен</h3>
                        <p class="text-muted">Заказ №{{ $order->id }}. Ожидаем подтверждение оплаты.</p>
                    @endif

                    <div class="border rounded p-3 mt-4 text-start">
                        <h6 class="fw-bold mb-3">Состав заказа:</h6>
                        @foreach($items as $item)
                        <div class="d-flex justify-content-between mb-1 small">
                            <span>{{ $item->name }} × {{ $item->quantity }}</span>
                            <span>{{ number_format($item->price * $item->quantity, 0, '', ' ') }} ₽</span>
                        </div>
                        @endforeach
                        <hr>
                        <div class="d-flex justify-content-between fw-bold">
                            <span>Итого:</span>
                            <span>{{ number_format($order->total, 0, '', ' ') }} ₽</span>
                        </div>
                    </div>

                    <a href="{{ route('catalog') }}" class="btn btn-primary mt-4">
                        Продолжить покупки
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
