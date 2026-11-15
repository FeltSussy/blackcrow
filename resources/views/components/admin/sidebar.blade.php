@php
    $navigation = [
        [
            'label' => 'Главная',
            'route' => 'admin.dashboard',
            'icon' => 'dashboard',
        ],
        [
            'label' => 'Новости',
            'route' => 'admin.articles.index',
            'icon' => 'news',
        ],
        [
            'label' => 'Продукция',
            'route' => null,
            'icon' => 'products',
        ],
        [
            'label' => 'Главный баннер',
            'route' => null,
            'icon' => 'banner',
        ],
        [
            'label' => 'Города',
            'route' => null,
            'icon' => 'cities',
        ],
        [
            'label' => 'Менеджеры',
            'route' => null,
            'icon' => 'managers',
        ],
    ];
@endphp

<aside
    class="flex h-screen shrink-0 flex-col border-r border-neutral-200 bg-white
        transition-all duration-300"
    :class="sidebarOpen ? 'w-[260px]' : 'w-[76px]'"
>
    {{-- Logo --}}
    <div class="flex h-20 items-center justify-between border-b border-neutral-100 px-5">

        <a
            href="{{ route('admin.dashboard') }}"
            class="overflow-hidden whitespace-nowrap text-xl font-black tracking-[-0.06em]"
            x-show="sidebarOpen"
            x-cloak
        >
            BLACKCROW
        </a>

        <button
            type="button"
            @click="sidebarOpen = !sidebarOpen"
            class="flex h-10 w-10 shrink-0 items-center justify-center
                rounded-xl text-neutral-500 transition hover:bg-neutral-100
                hover:text-black"
            aria-label="Свернуть или развернуть меню"
        >
            <svg
                class="h-5 w-5"
                fill="none"
                stroke="currentColor"
                stroke-width="1.8"
                viewBox="0 0 24 24"
            >
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M4 7h16M4 12h16M4 17h16"/>
            </svg>
        </button>
    </div>

    {{-- Navigation --}}
    <nav class="flex-1 space-y-1 overflow-y-auto px-3 py-6">

        @foreach ($navigation as $item)

            @php
                $routeExists = $item['route']
                    && Route::has($item['route']);

                $active = $routeExists
                    && request()->routeIs($item['route']);
            @endphp

            @if ($routeExists)
                <a
                    href="{{ route($item['route']) }}"
                    title="{{ $item['label'] }}"
                    @class([
                        'flex h-12 items-center gap-4 rounded-xl px-4',
                        'text-sm font-medium transition-colors',
                        'bg-neutral-900 text-white' => $active,
                        'text-neutral-600 hover:bg-neutral-100 hover:text-black' => !$active,
                    ])
                >
            @else
                <div
                    title="{{ $item['label'] }} — скоро"
                    class="flex h-12 cursor-not-allowed items-center gap-4
                        rounded-xl px-4 text-sm font-medium text-neutral-300"
                >
            @endif

                {{-- Icon --}}
                <span class="flex w-5 shrink-0 items-center justify-center">

                    @switch($item['icon'])

                        @case('dashboard')
                            <svg class="h-5 w-5" fill="none" stroke="currentColor"
                                stroke-width="1.7" viewBox="0 0 24 24">
                                <rect x="3" y="3" width="7" height="7" rx="1"/>
                                <rect x="14" y="3" width="7" height="7" rx="1"/>
                                <rect x="3" y="14" width="7" height="7" rx="1"/>
                                <rect x="14" y="14" width="7" height="7" rx="1"/>
                            </svg>
                            @break

                        @case('news')
                            <svg class="h-5 w-5" fill="none" stroke="currentColor"
                                stroke-width="1.7" viewBox="0 0 24 24">
                                <rect x="3" y="4" width="18" height="16" rx="2"/>
                                <path d="M7 8h5M7 12h10M7 16h10M15 8h2"/>
                            </svg>
                            @break

                        @case('products')
                            <svg class="h-5 w-5" fill="none" stroke="currentColor"
                                stroke-width="1.7" viewBox="0 0 24 24">
                                <path d="M4 7l8-4 8 4v10l-8 4-8-4V7z"/>
                                <path d="M4 7l8 4 8-4M12 11v10"/>
                            </svg>
                            @break

                        @case('banner')
                            <svg class="h-5 w-5" fill="none" stroke="currentColor"
                                stroke-width="1.7" viewBox="0 0 24 24">
                                <rect x="3" y="4" width="18" height="16" rx="2"/>
                                <circle cx="8" cy="9" r="1.5"/>
                                <path d="M3 17l6-5 4 3 4-5 4 4"/>
                            </svg>
                            @break

                        @case('cities')
                            <svg class="h-5 w-5" fill="none" stroke="currentColor"
                                stroke-width="1.7" viewBox="0 0 24 24">
                                <path d="M12 21s7-6 7-12a7 7 0 10-14 0c0 6 7 12 7 12z"/>
                                <circle cx="12" cy="9" r="2.5"/>
                            </svg>
                            @break

                        @case('managers')
                            <svg class="h-5 w-5" fill="none" stroke="currentColor"
                                stroke-width="1.7" viewBox="0 0 24 24">
                                <circle cx="9" cy="8" r="3"/>
                                <path d="M3 20v-2a6 6 0 0112 0v2M17 5a3 3 0 010 6M18 14a5 5 0 013 5v1"/>
                            </svg>
                            @break

                    @endswitch

                </span>

                <span
                    class="overflow-hidden whitespace-nowrap"
                    x-show="sidebarOpen"
                    x-cloak
                >
                    {{ $item['label'] }}
                </span>

            @if ($routeExists)
                </a>
            @else
                </div>
            @endif

        @endforeach

    </nav>

    {{-- Bottom --}}
    <div class="border-t border-neutral-100 p-3">

        <a
            href="/"
            target="_blank"
            rel="noopener noreferrer"
            class="flex h-12 items-center gap-4 rounded-xl px-4
                text-sm font-medium text-neutral-500
                transition hover:bg-neutral-100 hover:text-black"
            title="Открыть сайт"
        >
            <svg class="h-5 w-5 shrink-0" fill="none"
                stroke="currentColor" stroke-width="1.7"
                viewBox="0 0 24 24">
                <circle cx="12" cy="12" r="9"/>
                <path d="M3 12h18M12 3a15 15 0 010 18M12 3a15 15 0 000 18"/>
            </svg>

            <span x-show="sidebarOpen" x-cloak>
                Открыть сайт ↗
            </span>
        </a>

    </div>

</aside>