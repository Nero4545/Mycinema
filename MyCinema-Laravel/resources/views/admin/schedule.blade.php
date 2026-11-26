@extends('admin.layout')

@section('title', 'Schedule')

@section('content')
<div style="display:flex;align-items:center;justify-content:space-between;flex-wrap:wrap;gap:12px">
    <div>
        <h1 class="page-title">Schedule</h1>
        <p class="page-subtitle">{{ $start->format('d M') }} – {{ $start->copy()->addDays(6)->format('d M Y') }}</p>
    </div>
    <div style="display:flex;gap:8px">
        <a class="btn-cancel-admin" href="{{ route('admin.schedule', ['from' => $start->copy()->subWeek()->toDateString()]) }}">← Previous week</a>
        <a class="btn-cancel-admin" href="{{ route('admin.schedule') }}">Today</a>
        <a class="btn-cancel-admin" href="{{ route('admin.schedule', ['from' => $start->copy()->addWeek()->toDateString()]) }}">Next week →</a>
    </div>
</div>

@foreach ($days as $day)
    @php($daySessions = $screenings[$day->toDateString()] ?? collect())
    <div style="display:flex;align-items:center;gap:14px;margin:28px 0 14px">
        <div style="background:var(--accent);color:#fff;border-radius:8px;padding:6px 14px;font-family:'Bebas Neue',sans-serif;font-size:1.1rem;letter-spacing:1px;white-space:nowrap">
            {{ $day->format('D, d M Y') }}
            @if ($day->isToday())
                <span style="font-size:.75rem;background:rgba(255,255,255,.2);padding:2px 7px;border-radius:4px;margin-left:6px">TODAY</span>
            @elseif ($day->isTomorrow())
                <span style="font-size:.75rem;background:rgba(255,255,255,.2);padding:2px 7px;border-radius:4px;margin-left:6px">TOMORROW</span>
            @endif
        </div>
        <div style="flex:1;height:1px;background:var(--border)"></div>
        <div style="color:var(--muted);font-size:.8rem;white-space:nowrap">{{ $daySessions->count() }} {{ Str::plural('session', $daySessions->count()) }}</div>
    </div>

    @forelse ($daySessions as $s)
        <div style="background:var(--surface);border:1px solid var(--border);border-radius:10px;padding:16px 20px;margin-bottom:10px;display:flex;align-items:center;gap:16px">
            <img src="{{ $s->movie->poster_url }}" alt="" style="width:44px;height:62px;object-fit:cover;border-radius:5px;border:1px solid var(--border);flex-shrink:0">
            <div style="flex-shrink:0;min-width:56px;text-align:center;font-family:'Bebas Neue',sans-serif;font-size:1.6rem;color:var(--accent);line-height:1">
                {{ $s->starts_at->format('H:i') }}
            </div>
            <div style="flex:1;min-width:0">
                <div style="font-weight:600;font-size:.95rem;white-space:nowrap;overflow:hidden;text-overflow:ellipsis">{{ $s->movie->title }}</div>
                <div style="color:var(--muted);font-size:.8rem;margin-top:3px;display:flex;gap:12px;flex-wrap:wrap">
                    <span>🏛 {{ $s->hall->name }}</span>
                    @if ($s->movie->genre)<span>🎭 {{ $s->movie->genre }}</span>@endif
                    <span>⏱ {{ $s->movie->duration }} min</span>
                    <span>🎟 {{ $s->booked_count }} / {{ $s->hall->capacity() }} sold</span>
                </div>
            </div>
            <div style="flex-shrink:0;text-align:right">
                <div style="color:var(--accent);font-weight:700">{{ number_format($s->price, 2) }} €</div>
                <div style="color:var(--muted);font-size:.72rem">standard</div>
            </div>
            <div style="flex-shrink:0;display:flex;gap:6px">
                <a href="{{ route('admin.screenings.edit', $s) }}" class="btn-sm-edit">Edit</a>
            </div>
        </div>
    @empty
        <div style="color:var(--muted);font-size:.85rem;padding:4px 0 8px">No sessions.</div>
    @endforelse
@endforeach
@endsection
