<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }} · Bana Bot</title>
    <link rel="icon" href="{{ asset('bana-mark.svg') }}" type="image/svg+xml">
    <link rel="stylesheet" href="{{ asset('css/bana.css') }}?v={{ @filemtime(public_path('css/bana.css')) }}">
</head>
<body class="fi-body kb-error">
    <main>
        @include('filament.brand')
        <h1>{{ $title }}</h1>
        <p>{{ $text }}</p>
        <a class="kb-btn is-primary" href="{{ url($href ?? '/admin') }}">{{ $action ?? 'Go to Home' }}</a>
    </main>
</body>
</html>
