@extends('layouts.app')

@section('title', 'Select Seats — '.$screening->movie->title)

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/booking.css') }}">
@endpush

@section('content')
<div class="container booking-container py-5">
    <a href="{{ route('movies.show', $screening->movie) }}" class="btn btn-warning mb-4">← Back</a>
    <h1 class="text-orange mb-1">Select Seats</h1>

    <div class="summary-box mb-4">
        <h4>{{ $screening->movie->title }}</h4>
        <p class="mb-1"><strong>Date &amp; Time:</strong> {{ $screening->starts_at->format('d M Y, H:i') }}</p>
        <p class="mb-1"><strong>Hall:</strong> {{ $screening->hall->name }}
            <span style="color:var(--muted);font-size:.85rem">({{ $screening->hall->total_rows }} rows × {{ $screening->hall->seats_per_row }} seats)</span></p>
        <p class="mb-0">
            <strong>Standard:</strong> {{ number_format($screening->basePrice(), 2) }} €&nbsp;&nbsp;
            <strong>Premium (rows 1–{{ \App\Models\Hall::PREMIUM_ROWS }}):</strong> {{ number_format($screening->premiumPrice(), 2) }} €
        </p>
    </div>

    <div class="row g-4">
        <div class="col-lg-8">
            <div class="d-flex flex-wrap gap-3 mb-3" style="font-size:.85rem">
                <span><span class="legend-box" style="background:#2a2a3e"></span>Standard</span>
                <span><span class="legend-box" style="background:#3a2a50"></span>Premium</span>
                <span><span class="legend-box" style="background:#ff6f00"></span>Selected</span>
                <span><span class="legend-box" style="background:#1a1a1a;border:1px solid #333"></span>Taken</span>
            </div>
            <div class="screen">SCREEN</div>
            <div class="hall-wrap" id="hall-grid"></div>
        </div>

        <div class="col-lg-4">
            <div id="basket-card" class="summary-box" style="position:sticky;top:80px">
                <h5 class="mb-3">Your Order</h5>
                <div id="selected-list" class="mb-3">
                    <p style="color:var(--muted);font-size:.85rem">Click on an available seat</p>
                </div>
                <div class="d-flex justify-content-between mb-1" style="font-size:.85rem;color:var(--muted)">
                    <span>Seats:</span><span id="total-count">0</span>
                </div>
                <div class="d-flex justify-content-between mb-4">
                    <strong>Total:</strong>
                    <strong id="total-price" style="color:#ff6f00">0.00 €</strong>
                </div>

                <form action="{{ route('bookings.store', $screening) }}" method="POST" id="booking-form">
                    @csrf
                    <input type="hidden" name="seat_ids" id="seat-ids-input" value="">

                    <div class="mb-3">
                        <label for="name" class="form-label">Your name</label>
                        <input type="text" class="form-control @error('name') is-invalid @enderror" id="name" name="name" required
                               value="{{ old('name', auth()->user()?->name) }}">
                    </div>

                    @guest
                        <div class="mb-3">
                            <label class="form-label" for="bookingType">Booking type</label>
                            <select class="form-select" id="bookingType" name="booking_type">
                                <option value="guest" @selected(old('booking_type') !== 'register')>Without account</option>
                                <option value="register" @selected(old('booking_type') === 'register')>Create account</option>
                            </select>
                        </div>
                        <div class="mb-3">
                            <label for="email" class="form-label">E-mail</label>
                            <input type="email" class="form-control @error('email') is-invalid @enderror" id="email" name="email" required value="{{ old('email') }}">
                        </div>
                        <div class="mb-3 {{ old('booking_type') === 'register' ? '' : 'd-none' }}" id="passwordBlock">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" class="form-control @error('password') is-invalid @enderror" id="password" name="password" minlength="6">
                            <div class="form-text">Minimum 6 characters.</div>
                        </div>
                        @if (Route::has('login'))
                            <p style="font-size:.8rem;color:var(--muted)">Already have an account? <a href="{{ route('login') }}" style="color:#ff6f00">Log in</a></p>
                        @endif
                    @endguest

                    <button type="submit" id="submit-btn" class="btn btn-orange w-100" disabled>
                        Proceed to payment (0)
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
const SEATS      = @json($seats);
const BASE_PRICE = {{ $screening->basePrice() }};
const PREM_PRICE = {{ $screening->premiumPrice() }};
const MAX_SEATS  = {{ \App\Models\Screening::MAX_SEATS_PER_BOOKING }};
const selected   = new Map();

const byRow = {};
SEATS.forEach(s => (byRow[s.row_number] ??= []).push(s));

const hall = document.getElementById('hall-grid');
Object.keys(byRow).sort((a, b) => +a - +b).forEach(row => {
    const rowDiv = document.createElement('div');
    rowDiv.className = 'seat-row';
    const lbl = document.createElement('span');
    lbl.className = 'row-label';
    lbl.textContent = row;
    rowDiv.appendChild(lbl);
    byRow[row].forEach(seat => {
        const btn = document.createElement('button');
        btn.type = 'button';
        btn.dataset.id = seat.id;
        btn.textContent = seat.seat_number;
        const isPrem = seat.type === 'premium';
        if (seat.status === 'booked') {
            btn.className = 'seat taken';
            btn.disabled = true;
            btn.title = 'Seat taken';
        } else {
            btn.className = `seat ${isPrem ? 'prm' : 'std'}`;
            btn.title = `Row ${seat.row_number}, seat ${seat.seat_number} — ${isPrem ? 'premium' : 'standard'}`;
            btn.addEventListener('click', () => toggleSeat(seat, btn));
        }
        rowDiv.appendChild(btn);
    });
    hall.appendChild(rowDiv);
});

function seatClass(seat, isSelected) {
    const prem = seat.type === 'premium';
    return 'seat ' + (isSelected ? (prem ? 'sel-prm' : 'sel-std') : (prem ? 'prm' : 'std'));
}

function toggleSeat(seat, btn) {
    if (selected.has(seat.id)) {
        selected.delete(seat.id);
        btn.className = seatClass(seat, false);
    } else {
        if (selected.size >= MAX_SEATS) { alert(`Max ${MAX_SEATS} seats.`); return; }
        selected.set(seat.id, seat);
        btn.className = seatClass(seat, true);
    }
    renderBasket();
}

function renderBasket() {
    const list = document.getElementById('selected-list');
    const count = document.getElementById('total-count');
    const price = document.getElementById('total-price');
    const input = document.getElementById('seat-ids-input');
    const btn = document.getElementById('submit-btn');
    list.innerHTML = '';

    if (selected.size === 0) {
        list.innerHTML = '<p style="color:var(--muted);font-size:.85rem">Click on an available seat</p>';
        count.textContent = '0';
        price.textContent = '0.00 €';
        input.value = '';
        btn.disabled = true;
        btn.textContent = 'Proceed to payment (0)';
        return;
    }

    let total = 0;
    selected.forEach((seat, id) => {
        total += seat.type === 'premium' ? PREM_PRICE : BASE_PRICE;
        const pill = document.createElement('span');
        pill.className = 'pill';
        pill.innerHTML = `<span>${seat.row_number}×${seat.seat_number}${seat.type === 'premium' ? ' ★' : ''}</span><span class="rm" data-id="${id}">×</span>`;
        list.appendChild(pill);
    });
    list.querySelectorAll('.rm').forEach(rm => rm.addEventListener('click', () => {
        const id = +rm.dataset.id;
        const seat = selected.get(id);
        selected.delete(id);
        const seatBtn = hall.querySelector(`button[data-id="${id}"]`);
        if (seatBtn && seat) seatBtn.className = seatClass(seat, false);
        renderBasket();
    }));

    count.textContent = selected.size;
    price.textContent = total.toFixed(2) + ' €';
    input.value = [...selected.keys()].join(',');
    btn.disabled = false;
    btn.textContent = `Proceed to payment (${selected.size})`;
}

document.getElementById('booking-form').addEventListener('submit', e => {
    if (selected.size === 0) { e.preventDefault(); alert('Please select at least one seat.'); }
});
document.getElementById('bookingType')?.addEventListener('change', function () {
    const register = this.value === 'register';
    document.getElementById('passwordBlock').classList.toggle('d-none', !register);
    document.getElementById('password').required = register;
});
</script>
@endpush
