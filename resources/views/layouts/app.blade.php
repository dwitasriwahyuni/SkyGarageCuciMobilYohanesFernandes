
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Sky Garage Cuci Mobil')</title>

    {{-- Tailwind CSS dan Vite --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- CSS Company Profile dan Dashboard --}}
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    @stack('styles')
</head>

<body>

    @yield('content')

    @stack('scripts')

</body>
</html>
