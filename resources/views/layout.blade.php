<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Frame 24</title>
    <link rel="stylesheet" href="{{ asset('css/global.css') }}">
    <link rel="shortcut icon" href="{{ asset('img/icon/favicon.png') }}" type="image/x-icon">
</head>
<body>
    <div class="container">
        <x-layout.header />
        <main>
            @yield('main')
        </main>
        <x-layout.footer />
    </div>
</body>
<script src="{{ asset('js/main.js') }}"></script>
</html>