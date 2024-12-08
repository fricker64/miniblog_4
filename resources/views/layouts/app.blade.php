<!doctype html>
<html lang="en">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <title>@yield('title')</title>
    </head>

    <body class="min-h-screen flex flex-col">
        @include('layouts.navigation')
        <!-- Content goes here -->
        <div class="flex-grow">
            <!-- Main content of the page -->
            @yield('content')
        </div>
    
        <!-- Footer -->
        <footer class="bg-gray-800 text-white py-4 mt-auto">
            <div class="container mx-auto text-center">
                <p>&copy; 2024 Retro Collectors Forum, have a great day!</p>
            </div>
        </footer>
    </body>
</html>
