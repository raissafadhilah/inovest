<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel</title>

    {{-- Tailwind / CSS --}}
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-gray-100 text-gray-800">

    {{-- NAVBAR --}}
    <nav class="bg-black-600 text-black p-4 shadow-md">
        <div class="container mx-auto flex justify-between">
            <h1 class="text-xl font-semibold">Admin Panel</h1>

            <div class="flex gap-4">
                <a href="{{ route('admin.logout') }}" class="hover:underline text-red-300">Logout</a>
            </div>
        </div>
    </nav>

    {{-- CONTENT --}}
    <main class="container mx-auto p-6">
        @yield('content')
    </main>

</body>
</html>
