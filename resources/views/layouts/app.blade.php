<!doctype html>
<html lang="id">
@vite(['resources/css/style.css', 'resources/js/script.js'])
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>Kyrentz Travel</title>

    <!-- FONT -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">

</head>
<body>

<x-navbar />

@yield('content')

<x-footer />

</body>
</html>