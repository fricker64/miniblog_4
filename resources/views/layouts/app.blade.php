<!doctype html>
<html lang="en">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>@yield('title')</title>
    </head>

    <body class="bg-gray-200 font-sans text-gray-800">
        <nav class="navbar bg-gray-800 p-4">
            <div class="navbar-container flex justify-between items-center">
                <!-- Navbar Title -->
                <a href="{{ route('users.index') }}" class="navbar-title text-white font-bold">Retro Consoles Forum</a>
        
                <!-- Dropdown for logged-in user -->
                @auth
                <div x-data="{ open: false }" class="relative">
                    <button @click="open = ! open" class="text-white flex items-center">
                        <span>{{ Auth::user()->name }}</span> <!-- Display logged-in user's name -->
                        <svg class="w-6 h-6 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                    </button>
        
                    <div x-show="open" @click.away="open = false" class="absolute right-0 mt-2 w-48 bg-white border border-gray-200 rounded-md shadow-lg">
                        <div class="py-2">
                            <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">My Profile</a>
                            <a href="{{ route('profile.edit') }}" class="block px-4 py-2 text-sm text-gray-700 hover:bg-gray-100">Edit Profile</a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="block w-full px-4 py-2 text-sm text-gray-700 text-left hover:bg-gray-100">Log Out</button>
                            </form>
                        </div>
                    </div>
                </div>
                @endauth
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