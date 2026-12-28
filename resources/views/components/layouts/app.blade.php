<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{ $title ? "$title - Pondok Pesantren Al Hikam" : 'Pondok Pesantren Al Hikam' }}</title>
    <link rel="icon" type="image/png" sizes="32x32"
        href="{{ asset('favicon.png') }}?v={{ filemtime(public_path('favicon.png')) }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-hikam-bg bg-hikam-glow text-hikam-ink antialiased">
    {{ $slot }}
</body>

</html>
