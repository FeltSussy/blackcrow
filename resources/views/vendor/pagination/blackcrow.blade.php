@if ($paginator->hasPages())

    <nav
        role="navigation"
        aria-label="Навигация по страницам"
        class="flex flex-wrap items-center justify-center gap-2"
    >

        {{-- Previous --}}
        @if ($paginator->onFirstPage())
            <span
                class="inline-flex h-10 items-center justify-center
                    rounded-xl border border-neutral-200
                    px-4 text-sm font-medium text-neutral-300
                    cursor-not-allowed"
            >
                ← Назад
            </span>
        @else
            <a
                href="{{ $paginator->previousPageUrl() }}"
                rel="prev"
                class="inline-flex h-10 items-center justify-center
                    rounded-xl border border-neutral-200
                    px-4 text-sm font-medium text-neutral-700
                    transition hover:border-neutral-900
                    hover:bg-neutral-900 hover:text-white"
            >
                ← Назад
            </a>
        @endif

        {{-- Page numbers --}}
        @foreach ($elements as $element)

            {{-- Dots --}}
            @if (is_string($element))
                <span class="px-2 text-sm text-neutral-400">
                    {{ $element }}
                </span>
            @endif

            {{-- Pages --}}
            @if (is_array($element))
                @foreach ($element as $page => $url)

                    @if ($page == $paginator->currentPage())
                        <span
                            aria-current="page"
                            class="flex h-10 min-w-10 items-center justify-center
                                rounded-xl bg-neutral-900 px-3
                                text-sm font-semibold text-white"
                        >
                            {{ $page }}
                        </span>
                    @else
                        <a
                            href="{{ $url }}"
                            class="flex h-10 min-w-10 items-center justify-center
                                rounded-xl border border-neutral-200
                                px-3 text-sm font-medium text-neutral-700
                                transition hover:border-neutral-900
                                hover:bg-neutral-900 hover:text-white"
                        >
                            {{ $page }}
                        </a>
                    @endif

                @endforeach
            @endif

        @endforeach

        {{-- Next --}}
        @if ($paginator->hasMorePages())
            <a
                href="{{ $paginator->nextPageUrl() }}"
                rel="next"
                class="inline-flex h-10 items-center justify-center
                    rounded-xl border border-neutral-200
                    px-4 text-sm font-medium text-neutral-700
                    transition hover:border-neutral-900
                    hover:bg-neutral-900 hover:text-white"
            >
                Вперёд →
            </a>
        @else
            <span
                class="inline-flex h-10 items-center justify-center
                    rounded-xl border border-neutral-200
                    px-4 text-sm font-medium text-neutral-300
                    cursor-not-allowed"
            >
                Вперёд →
            </span>
        @endif

    </nav>

@endif