<nav class="bg-white border-b border-gray-100 shadow-sm">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16 items-center">

            <!-- Left Side (Logo / Title) -->
            <div class="flex items-center space-x-6">
                <a href="{{ route('home') }}" class="text-lg font-semibold text-gray-800 hover:text-gray-900">
                    Quiz Platform
                </a>
            </div>

            <!-- Right Side (User / Auth Links) -->
            <div class="flex items-center space-x-5">
                @auth
                    <span class="text-gray-800 font-medium">{{ auth()->user()->name }}</span>

                    <!-- Divider Line for Space -->
                    <div class="border-l border-gray-300 h-5 mx-2"></div>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                            class="text-gray-600 hover:text-gray-900 font-medium transition duration-150 ease-in-out">
                            Logout
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="text-gray-600 hover:text-gray-900 font-medium">Login</a>
                    <a href="{{ route('register') }}" class="text-gray-600 hover:text-gray-900 font-medium">Register</a>
                @endauth
            </div>
        </div>
    </div>
</nav>
