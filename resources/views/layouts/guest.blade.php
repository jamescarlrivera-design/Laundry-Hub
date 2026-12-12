<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Authentication')</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('styles')
</head>

<body class="min-h-screen bg-gray-100">

    <main class="min-h-screen flex items-center justify-center px-4 py-8">

        <div class="w-full max-w-md">

            {{-- Logo / Branding --}}
            <div class="text-center mb-8">
                <h1 class="text-3xl font-bold text-blue-600">
                    Laundry Hub
                </h1>

                <p class="text-gray-500 mt-2">
                    Your laundry, our priority.
                </p>
            </div>

            {{-- Authentication Content --}}
            <div class="bg-white rounded-2xl shadow-lg p-8">

                @yield('content')

            </div>

            {{-- Footer --}}
            <p class="text-center text-sm text-gray-500 mt-6">
                &copy; {{ date('Y') }} Laundry Hub. All rights reserved.
            </p>

        </div>

    </main>

    @stack('scripts')

</body>
</html>
