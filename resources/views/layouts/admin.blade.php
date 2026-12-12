<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Dashboard') | Laundry Hub</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100">

    <div class="min-h-screen flex">

        {{-- Sidebar --}}
        <aside class="w-64 bg-slate-900 text-white min-h-screen">
            <div class="p-6 border-b border-gray-700">
                <h1 class="text-xl font-bold">Laundry Hub</h1>
                <p class="text-sm text-gray-400">Admin Panel</p>
            </div>

            <nav class="p-4 space-y-2">

                <a href="{{ route('profile.edit') }}"
                    class="block px-4 py-3 rounded-lg text-gray-300 hover:bg-blue-700 hover:text-white">
                    Profile
                </a>

                <a href="{{ route('admin.dashboard') }}"
                    class="block px-4 py-3 rounded-lg text-gray-300 hover:bg-blue-700 hover:text-white">
                    Dashboard
                </a>

                <a href="{{ route('admin.requests.index') }}" class="block px-4 py-3 rounded-lg text-gray-300 hover:bg-blue-700 hover:text-white">
                    Laundry Requests
                </a>

                <a href="#" class="block px-4 py-3 rounded-lg text-gray-300 hover:bg-blue-700 hover:text-white">
                    Branches
                </a>

                <a href="#" class="block px-4 py-3 rounded-lg text-gray-300 hover:bg-blue-700 hover:text-white">
                    Services
                </a>

                <a href="{{ route('admin.employees.index') }}" class="block px-4 py-3 rounded-lg text-gray-300 hover:bg-blue-700 hover:text-white">
                    Staff Management
                </a>

                <a href="#" class="block px-4 py-3 rounded-lg text-gray-300 hover:bg-blue-700 hover:text-white">
                    Customers
                </a>

            </nav>
        </aside>

        {{-- Main Content --}}
        <div class="flex-1 flex flex-col">

            {{-- Top Navigation --}}
            <header class="bg-white shadow-sm px-6 py-4 flex justify-between items-center">
                <h2 class="text-xl font-semibold text-gray-800">
                    @yield('page-heading', 'Dashboard')
                </h2>

                <div class="flex items-center gap-4">
                    <span class="text-gray-600">
                        {{ auth()->user()->name ?? 'Admin' }}
                    </span>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2 rounded-lg">
                            Logout
                        </button>
                    </form>
                </div>
            </header>

            {{-- Page Content --}}
            <main class="p-6 flex-1">

                @if(session('success'))
                    <div class="bg-green-100 text-green-700 p-4 rounded-lg mb-4">
                        {{ session('success') }}
                    </div>
                @endif

                @if(session('error'))
                    <div class="bg-red-100 text-red-700 p-4 rounded-lg mb-4">
                        {{ session('error') }}
                    </div>
                @endif

                @yield('content')

            </main>

        </div>

    </div>

</body>

</html>