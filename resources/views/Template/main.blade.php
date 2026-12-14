<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>
    @vite(['resources/sass/app.scss', 'resources/js/app.js'])
    @yield('hidden')
</head>
<body>
    @include('template.header')
    <div class="py-3 px-3">       
        @yield('content')
    </div>
</body>
</html>