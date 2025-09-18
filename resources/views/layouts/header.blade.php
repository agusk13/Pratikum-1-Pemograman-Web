<!-- resources/views/layouts/app.blade.php -->
<html>
    <head>
        @include('layouts.header')
    </head>
    <body>
        @yield('content')
        @include('layouts.footer')
    </body>
</html>
