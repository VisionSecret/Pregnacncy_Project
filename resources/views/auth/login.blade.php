<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'Laravel') }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body>
    <div class="min-h-screen flex items-center justify-center bg-gradient-to-br from-pink-50 via-white to-pink-100 px-4">
        <div class="w-full max-w-md bg-white shadow-2xl rounded-2xl p-6 sm:p-8 border border-gray-100">

            <!-- Logo -->
            <div class="text-center mb-8">
                <img src="https://updated.worldofmedicalsaviours.com/lovable-uploads/5dea2259-6422-4673-924d-2d4e7391fa33.png"
                    alt="Pregnancy Journey Logo" class="h-20 mx-auto">
                <h2 class="mt-4 text-3xl font-bold text-gray-800">Admin Portal</h2>
                <p class="text-gray-500 mt-1">Sign in to manage Pregnancy Journey</p>
            </div>

            <!-- Form -->
            <form method="POST" action="{{ route('login.submit') }}" class="space-y-6">
                @csrf

                <!-- Email -->
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700 mb-1">Email Address</label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-400">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                            </svg>
                        </span>
                        <input type="email" name="email" id="email"
                            value="{{ old('email') ?? Cookie::get('admin_email') }}" required
                            class="pl-10 pr-3 py-3 w-full border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-pink-500 focus:border-pink-500"
                            placeholder="admin@pregnancyjourney.com">
                    </div>
                    @error('email')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Password -->
                <div>
                    <div class="flex items-center justify-between mb-1">
                        <label for="password" class="text-sm font-medium text-gray-700">Password</label>
                        <a href="" class="text-sm text-pink-600 hover:text-pink-700">Forgot password?</a>
                    </div>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 flex items-center pl-3 text-gray-400">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 11c0 1.1-.9-2-.9-2s-2-.9-2-2 2-2 2-2 2 .9 2 2zm0 0c0 1.1-.9 2-.9 2s-2-.9-2-2 2-2 2-2 2 .9 2 2z" />
                            </svg>
                        </span>
                        <input type="password" name="password" id="password" required
                            class="pl-10 pr-10 py-3 w-full border border-gray-300 rounded-lg shadow-sm focus:ring-2 focus:ring-pink-500 focus:border-pink-500"
                            placeholder="••••••••">
                        <button type="button"
                            class="absolute inset-y-0 right-0 flex items-center pr-3 text-gray-400 hover:text-gray-600"
                            onclick="togglePassword()">
                            <svg id="toggle-password" class="h-5 w-5" fill="none" stroke="currentColor"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                            </svg>
                        </button>
                    </div>
                    @error('password')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Remember me -->
                <div class="flex items-center">
                    <input type="checkbox" name="remember" id="remember"
                        {{ old('remember') || Cookie::get('admin_email') ? 'checked' : '' }}
                        class="h-4 w-4 text-pink-600 border-gray-300 rounded focus:ring-pink-500">
                    <label for="remember" class="ml-2 block text-sm text-gray-700">Remember me</label>
                </div>

                <!-- Submit -->
                <div>
                    <button type="submit"
                        class="w-full bg-gradient-to-r from-pink-500 to-pink-600 text-white py-3 rounded-lg font-semibold shadow-md hover:from-pink-600 hover:to-pink-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-pink-500">
                        Sign In
                    </button>
                </div>
            </form>

            <!-- Footer -->
            <div class="text-center mt-6 text-xs text-gray-500">
                <p>Pregnancy Journey Admin Panel © {{ date('Y') }}</p>
            </div>
        </div>
    </div>

    <script>
        function togglePassword() {
            const password = document.getElementById('password');
            const toggleIcon = document.getElementById('toggle-password');
            if (password.type === 'password') {
                password.type = 'text';
                toggleIcon.classList.add("text-pink-500");
            } else {
                password.type = 'password';
                toggleIcon.classList.remove("text-pink-500");
            }
        }
    </script>
</body>

</html>
