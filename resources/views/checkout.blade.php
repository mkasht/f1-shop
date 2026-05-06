@extends('layouts.app')

@section('title', 'Выбор мест')

@section('content')

<div class="checkout-page">
    <div class="container">
        <h1 class="page-title">Выбор мест</h1>
        
        <!-- Информация о сеансе -->
        <div class="session-info">
            <div class="session-card">
                <h2 class="movie-title">{{ $session->movie->title }}</h2>
                <div class="session-details">
                    <span class="detail"> {{ $session->start_time->format('d.m.Y') }}</span>
                    <span class="detail"> {{ $session->start_time->format('H:i') }}</span>
                    <span class="detail"> {{ $session->hall->name }}</span>
                    <span class="detail"> {{ number_format($session->price, 0, '.', ' ') }} ₽</span>
                </div>
            </div>
        </div>
        
        <!-- Схема зала -->
        <div class="hall-scheme">
            <h2 class="scheme-title">Выберите места</h2>
            
            <div class="screen">ЭКРАН</div>
            
            <div class="seats-container">
                @php
                    $seatsByRow = $session->hall->seats->groupBy('row');
                @endphp
                
                @foreach($seatsByRow as $rowNumber => $seats)
                    <div class="seat-row">
                        <span class="row-number">{{ $rowNumber }}</span>
                        
                        <div class="seats-row">
                            @foreach($seats as $seat)
                                @php
                                    $isBooked = $session->bookings()
                                        ->where('status', '!=', 'cancelled')
                                        ->whereHas('seats', function($q) use ($seat) {
                                            $q->where('seat_id', $seat->id);
                                        })->exists();
                                @endphp
                                
                                <button 
                                    class="seat {{ $isBooked ? 'booked' : ($seat->is_vip ? 'vip' : 'available') }}"
                                    data-seat-id="{{ $seat->id }}"
                                    data-row="{{ $seat->row }}"
                                    data-number="{{ $seat->number }}"
                                    {{ $isBooked ? 'disabled' : '' }}
                                    onclick="toggleSeat(this)"
                                >
                                    {{ $seat->number }}
                                </button>
                            @endforeach
                        </div>
                        
                        <span class="row-number">{{ $rowNumber }}</span>
                    </div>
                @endforeach
            </div>
            
            <!-- Легенда -->
            <div class="seat-legend">
                <div class="legend-item">
                    <div class="seat available"></div>
                    <span>Свободно</span>
                </div>
                <div class="legend-item">
                    <div class="seat booked"></div>
                    <span>Занято</span>
                </div>
                <div class="legend-item">
                    <div class="seat vip"></div>
                    <span>VIP</span>
                </div>
                <div class="legend-item">
                    <div class="seat selected"></div>
                    <span>Выбрано</span>
                </div>
            </div>
        </div>
        
        <!-- Информация о выборе -->
        <div class="booking-summary">
            <h3 class="summary-title">Выбранные места</h3>
            <div id="selected-seats" class="selected-seats">
                <p class="no-seats">Выберите места для бронирования</p>
            </div>
            
            <div class="total-price">
                <span>Итого:</span>
                <span id="total-amount">0 ₽</span>
            </div>
            
            <form action="{{ route('booking.store') }}" method="POST" id="booking-form">
                @csrf
                <input type="hidden" name="session_id" value="{{ $session->id }}">
                <div id="seats-input"></div>
                <button type="submit" class="btn btn-primary btn-large" id="book-btn" disabled>
                    Забронировать
                </button>
            </form>
        </div>
    </div>
</div>

<script>
let selectedSeats = [];
const seatPrice = {{ $session->price }};

function toggleSeat(button) {
    const seatId = button.dataset.seatId;
    const row = button.dataset.row;
    const number = button.dataset.number;
    
    if (button.classList.contains('booked')) return;
    
    const index = selectedSeats.findIndex(s => s.id == seatId);
    
    if (index > -1) {
        selectedSeats.splice(index, 1);
        button.classList.remove('selected');
    } else {
        selectedSeats.push({ id: seatId, row: row, number: number });
        button.classList.add('selected');
    }
    
    updateSummary();
}

function updateSummary() {
    const container = document.getElementById('selected-seats');
    const seatsInput = document.getElementById('seats-input');
    const totalAmount = document.getElementById('total-amount');
    const bookBtn = document.getElementById('book-btn');
    
    if (selectedSeats.length === 0) {
        container.innerHTML = '<p class="no-seats">Выберите места для бронирования</p>';
        seatsInput.innerHTML = '';
        totalAmount.textContent = '0 ₽';
        bookBtn.disabled = true;
    } else {
        let html = '<div class="selected-list">';
        let inputsHtml = '';
        
        selectedSeats.forEach(seat => {
            html += `<div class="selected-seat">Ряд ${seat.row}, Место ${seat.number}</div>`;
            inputsHtml += `<input type="hidden" name="seats[]" value="${seat.id}">`;
        });
        
        html += '</div>';
        container.innerHTML = html;
        seatsInput.innerHTML = inputsHtml;
        
        const total = selectedSeats.length * seatPrice;
        totalAmount.textContent = total.toLocaleString('ru-RU') + ' ₽';
        bookBtn.disabled = false;
    }
}
</script>
@endsection