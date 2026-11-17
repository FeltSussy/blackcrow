@props([
    'title' => 'Панель управления — Blackcrow',
])

<!DOCTYPE html>
<html lang="ru">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>{{ $title }}</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <link
        href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800;900&display=swap"
        rel="stylesheet"
    >

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        [x-cloak] {
            display: none !important;
        }
    </style>
</head>

<body class="bg-[#f5f5f3] font-sans text-neutral-900 antialiased">

    <div
        x-data="{ sidebarOpen: true }"
        class="flex h-screen overflow-hidden"
    >
        {{-- Sidebar --}}
        <x-admin.components.sidebar />

        {{-- Main area --}}
        <div class="flex min-w-0 flex-1 flex-col overflow-hidden">

            <x-admin.components.header />

            <main class="flex-1 overflow-y-auto p-6 lg:p-10">
                {{ $slot }}
            </main>

        </div>
    </div>

</body>
</html>