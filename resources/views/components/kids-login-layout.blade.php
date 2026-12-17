<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Kind Step') }} - Kids Zone</title>

    <link rel="icon" type="image/png" href="{{ asset('icon.svg') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;500;600;700;800;900&display=swap"
        rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">

    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <style>
        [x-cloak] {
            display: none !important;
        }

        body {
            margin: 0;
            overflow: hidden;
            background: #f8fafc;
            font-family: 'Outfit', sans-serif;
            height: 100vh;
        }

        .kids-bg {
            background:
                radial-gradient(circle at 100% 0%, rgba(251, 191, 36, 0.15) 0%, transparent 45%),
                radial-gradient(circle at 0% 100%, rgba(249, 115, 22, 0.12) 0%, transparent 45%),
                radial-gradient(circle at 50% 50%, rgba(251, 191, 36, 0.08) 0%, transparent 100%),
                #ffffff;
            height: 100%;
            width: 100%;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 1rem;
            position: relative;
        }
    </style>
</head>

<body class="antialiased">
    <div class="kids-bg">
        <main class="w-full flex items-center justify-center overflow-hidden">
            {{ $slot }}
        </main>
    </div>
</body>

</html>