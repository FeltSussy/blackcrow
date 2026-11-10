<header
    x-data="{ mobileMenuOpen: false }"
    class="relative z-50 px-4 pt-4 md:px-6"
>
    <nav
        class="mx-auto flex max-w-[1500px] items-center justify-between
            rounded-full bg-white px-6 py-4 shadow-sm
            md:px-10"
    >

        {{-- Logo --}}
        <a
            href="/"
            class="text-xl font-black tracking-tight md:text-2xl"
        >
            BLACKCROW
        </a>

        {{-- Desktop navigation --}}
        <div class="hidden items-center gap-2 lg:flex">

            @foreach ([
                ['Главная', '/'],
                ['Новости', '/news'],
                ['Продукция', '/products'],
                ['Информация', '/information'],
                ['Города', '/cities'],
            ] as [$label, $url])

                <a
                    href="{{ $url }}"
                    @class([
                        'rounded-full px-5 py-3 text-sm transition-colors',
                        'bg-black text-white' => request()->is(
                            trim($url, '/') ?: '/'
                        ),
                        'hover:bg-neutral-100' => !request()->is(
                            trim($url, '/') ?: '/'
                        ),
                    ])
                >
                    {{ $label }}
                </a>

            @endforeach

        </div>

        {{-- Desktop contact --}}
        <a
            href="/information"
            class="pill-button hidden bg-black text-white
                hover:bg-neutral-800 lg:inline-flex"
        >
            Связаться
            <span aria-hidden="true">↗</span>
        </a>

        {{-- Mobile menu button --}}
        <button
            type="button"
            class="flex h-11 w-11 items-center justify-center
                rounded-full bg-black text-white lg:hidden"
            @click="mobileMenuOpen = !mobileMenuOpen"
            :aria-expanded="mobileMenuOpen.toString()"
            aria-label="Открыть меню"
            aria-controls="mobile-navigation"
        >
            <span
                class="text-xl"
                x-text="mobileMenuOpen ? '×' : '☰'"
            ></span>
        </button>

    </nav>

    {{-- Mobile navigation --}}
    <div
        id="mobile-navigation"
        x-cloak
        x-show="mobileMenuOpen"
        x-transition.opacity.duration.200ms
        @keydown.escape.window="mobileMenuOpen = false"
        class="mx-auto mt-2 max-w-[1500px] rounded-[28px]
            bg-white p-5 shadow-lg lg:hidden"
    >
        <div class="flex flex-col gap-2">

            <a href="/" class="rounded-xl p-3 hover:bg-neutral-100">
                Главная
            </a>

            <a href="/news" class="rounded-xl p-3 hover:bg-neutral-100">
                Новости
            </a>

            <a href="/products" class="rounded-xl p-3 hover:bg-neutral-100">
                Продукция
            </a>

            <a href="/information" class="rounded-xl p-3 hover:bg-neutral-100">
                Информация
            </a>

            <a href="/cities" class="rounded-xl p-3 hover:bg-neutral-100">
                Города
            </a>

        </div>
    </div>
</header>