<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>Bana Bot</title>
    <link rel="icon" href="{{ asset('bana-mark.svg') }}" type="image/svg+xml">
    <link rel="stylesheet" href="{{ asset('css/bana.css') }}?v={{ filemtime(public_path('css/bana.css')) }}">
</head>
<body class="kb-landing">
    <span class="kb-brand"><i>B</i>Bana Bot</span>
    <a class="kb-btn is-primary" href="{{ url('/admin') }}">Open the admin panel</a>
</body>
</html>
