@if (session('status') || $errors->any())
    <div class="container mt-3">
        @if (session('status'))
            <div class="flash flash--ok">{{ session('status') }}</div>
        @endif
        @if ($errors->any())
            <div class="flash flash--error">
                @foreach ($errors->all() as $error)
                    <div>{{ $error }}</div>
                @endforeach
            </div>
        @endif
    </div>
@endif
