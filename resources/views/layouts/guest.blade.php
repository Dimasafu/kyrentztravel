<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Kyrentz Travel Admin</title>
    <link rel="icon"
          type="image/png"
          href="/faviconnew.png">

    <meta name="csrf-token" content="{{ csrf_token() }}">

    {{-- FONT --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">

    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap"
        rel="stylesheet">

    {{-- VITE --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])

</head>

<body>

    <div class="auth-page">

        <div class="auth-overlay"></div>

        <div class="auth-container">

            <!-- LEFT -->
            <div class="auth-left">

                <div class="auth-brand">
                    KYRENTZ TRAVEL
                </div>

                <h1>
                    Explore
                    <br>
                    Bintan Island
                </h1>

                <p>
                    Premium Bintan Tour, Travel &
                    Car Rental Services with trusted
                    local experience.
                </p>

            </div>

            <!-- RIGHT -->
            <div class="auth-right">

                <div class="auth-card">

                    {{ $slot }}

                </div>

            </div>

        </div>

    </div>

</body>

</html>