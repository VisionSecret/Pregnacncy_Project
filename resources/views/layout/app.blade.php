<!-- resources/views/layout/app.blade.php -->
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ config('app.name', 'Pregnancy Journey') }}</title>

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700&display=swap" rel="stylesheet" />

    <!-- Prevent Alpine x-cloak flash -->
    <style>
        [x-cloak] { display: none !important; }
    </style>

    <!-- Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="font-inter antialiased bg-gray-50 text-gray-800">
    <div class="min-h-screen flex flex-col">

        <!-- Navbar -->
        <header class="bg-white shadow-md">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 flex justify-between items-center">
                <a href="{{ url('/') }}" class="flex items-center space-x-2">
                    <img src="https://updated.worldofmedicalsaviours.com/lovable-uploads/5dea2259-6422-4673-924d-2d4e7391fa33.png" alt="Logo" class="h-10">
                    <span class="text-lg font-bold text-pink-600">Pregnancy Journey</span>
                </a>

                @auth
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                            class="bg-pink-500 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-pink-600">
                            Logout
                        </button>
                    </form>
                @endauth
            </div>
        </header>

        <!-- Main Content -->
        <main class="flex flex-1 h-screen">
            <!-- Sidebar -->
            <aside class="w-1/5 bg-gray-100 p-4">
                <h2 class="text-xl font-semibold mb-4">Sidebar</h2>
                <ul class="space-y-2">
                    <li><a href="{{ route('superadmin.dashboard') }}" class="text-blue-600 hover:underline">Dashboard</a></li>
                    <li><a href="{{ route('superadmin.admins.index') }}" class="text-blue-600 hover:underline">Administrators</a></li>
                    <li><a href="{{ route('admin.doctors.index') }}" class="text-blue-600 hover:underline">Doctors</a></li>
                    <li><a href="{{ route('superadmin.categories.index') }}" class="text-blue-600 hover:underline">Blog Categories</a></li>
                </ul>
            </aside>

            <!-- Content -->
            <div class="w-4/5 p-6">
                <div class="container-fluid">
                    @yield('content')
                </div>
            </div>
        </main>

        <!-- Footer -->
        <footer class="bg-gray-100 py-4 text-center text-sm text-gray-500">
            <p>&copy; {{ date('Y') }} Pregnancy Journey. All rights reserved.</p>
        </footer>
    </div>

    <!-- Alpine.js -->
    <script src="//unpkg.com/alpinejs" defer></script>
</body>
</html>