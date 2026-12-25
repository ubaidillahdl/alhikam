<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>{{ $title ? "$title - Pondok Pesantren Al Hikam" : 'Pondok Pesantren Al Hikam' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="px-2 mx-auto max-w-5xl py-8 sm:py-10 md:py-12 bg-hikam-bg">
    {{ $slot }}
</body>

</html>
