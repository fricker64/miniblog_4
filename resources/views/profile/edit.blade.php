<nav class="navbar">
    <div class="navbar-container">
        <!-- Navbar Title -->
        <a href="{{ route('users.index') }}" class="navbar-title">Retro Consoles Forum</a>

        <!-- Dropdown for logged-in user -->
        @auth
        <div x-data="{ open: false }" class="relative">
            <button @click="open = ! open">
                <span>{{ Auth::user()->name }}</span> <!-- Display logged-in user's name -->
                <svg class="w-6 h-6 ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                </svg>
            </button>

            <div x-show="open" @click.away="open = false" class="absolute">
                <div class="py-2">
                    <a href="{{ route('profile.edit') }}" class="block">My Profile</a>
                    <a href="{{ route('profile.edit') }}" class="block">Edit Profile</a>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="block">Log Out</button>
                    </form>
                </div>
            </div>
        </div>
        @endauth
    </div>
</nav>
