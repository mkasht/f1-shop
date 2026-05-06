@extends('layouts.app')
@section('title', 'Бронь успешна')
@section('content')
    <div style="text-align: center; padding: 40px 20px; background: #fff; border: 1px solid #ddd; max-width: 600px; margin: 0 auto;">
        <h2 style="color: #4caf50; margin-bottom: 20px;">✅ Бронь успешно создана!</h2>
        
        <div style="text-align: left; margin-bottom: 20px; line-height: 1.8;">
            <p><strong>Номер брони:</strong> #{{ $booking->id }}</p>
            <p><strong>Фильм:</strong> {{ $booking->session->movie->title }}</p>
            <p><strong>Зал:</strong> {{ $booking->session->hall->name }}</p>
            <p><strong>Время:</strong> {{ $booking->session->start_time->format('d.m.Y H:i') }}</p>
            <p><strong>Места:</strong> 
                @foreach($booking->seats as $seat)
                    {{ $seat->row }} ряд, {{ $seat->number }} место{{ !$loop->last ? ', ' : '' }}
                @endforeach
            </p>
            <p><strong>Итого:</strong> {{ $booking->total_price }} ₽</p>
            <p><strong>Статус:</strong> Ожидает оплаты</p>
        </div>

        <a href="{{ route('index') }}" class="btn">На главную</a>
    </div>
@endsection