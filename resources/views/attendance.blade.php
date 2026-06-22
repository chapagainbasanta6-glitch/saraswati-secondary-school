<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>SIMS Portal — Saraswati Secondary School</title>

    {{-- Fonts --}}
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    {{-- Leaflet Maps (If required for your dashboard) --}}
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"/>
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

    {{-- Vite Assets --}}
    @viteReactRefresh
    @vite(['resources/js/attendance.jsx'])

    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body {
            background: #0a0a0f;
            font-family: 'Plus Jakarta Sans', sans-serif;
            color: #ffffff;
        }
        #attendance-root { min-height: 100vh; }
    </style>
</head>
<body>

    {{-- The React Application Mount Point --}}
    <div id="attendance-root"></div>

</body>
</html>
