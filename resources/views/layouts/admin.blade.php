<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Admin - Kyrentz Travel</title>
    <link rel="icon"
          type="image/png"
          href="/faviconnew.png">

    @vite(['resources/css/admin.css', 'resources/js/script.js'])

    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
</head>
<body>

<div class="admin-layout">

    {{-- SIDEBAR --}}
    @include('admin.partials.sidebar')

    <div class="main-content">

        {{-- TOPBAR --}}
        @include('admin.partials.navbar')

        <main class="content-area">
            @yield('content')
        </main>

    </div>

</div>

<script src="https://unpkg.com/lucide@latest"></script>

<script>
    lucide.createIcons();
</script>
</body>
</html>