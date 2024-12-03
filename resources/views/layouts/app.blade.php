<!doctype html>

<html lang="en">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <head>
        <title>Users Page - @yield('title')</title>
    </head>

    <body>
        <h1>Users page - @yield('title')</h1>

        <div>
            @yield('content')
        </div>

    </body>
</html>



