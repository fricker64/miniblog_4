<!doctype html>
<html lang="en">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>@yield('title')</title>
    </head>

    <body class="bg-gray-200 font-sans text-gray-800">
        <!-- Navbar -->
        <nav class="navbar">
            <div class="navbar-container">
                <a href="{{ route('users.index') }}" class="navbar-title">Retro Consoles Forum</a>
            </div>
        </nav>

        <!-- Main Content -->
        @yield('content')
        

        <!-- Footer -->
        <footer class="bg-gray-800 text-white py-4">
            <div class="container mx-auto text-center">
                <p>&copy; 2024 Your Application Name. All rights reserved.</p>
            </div>
        </footer>
    </body>
</html>