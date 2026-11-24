BOOKING CONFIRMED — #{{ $booking->id }}

Movie: {{ $booking->screening->movie->title }}
Date:  {{ $booking->screening->starts_at->format('d M Y, H:i') }}
Hall:  {{ $booking->screening->hall->name }}
Name:  {{ $booking->name }}

Seats:
@foreach ($booking->seatLabels() as $label)
  - {{ $label }}
@endforeach

Total: {{ number_format($booking->total_price, 2) }} EUR

Please show this email at the cinema entrance.
© {{ date('Y') }} {{ config('app.name') }}
