
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'SKY Garage | Cuci Mobil & Detailing')</title>

    <meta name="description" content="Informasi layanan, harga, lokasi, dan booking Sky Garage.">

    <link rel="icon" href="{{ asset('images/logonya.png') }}">

    <!-- CSS Company Profile lama -->
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
</head>

<body>

    @yield('content')

    <!-- JavaScript Company Profile lama -->
    <script src="{{ asset('js/config.js') }}"></script>
    <script src="{{ asset('js/gallery-data.js') }}"></script>
    <script src="{{ asset('js/main.js') }}"></script>

</body>
</html>
