@props(['slides'])

<section
    x-data="heroSlider({{ count($slides) }})"
    @mouseenter="stop()"
    @mouseleave="start()"
    class="relative mt-4 overflow-hidden rounded-[28px]
        bg-neutral-900 text-white md:mx-4 md:rounded-[36px]"
>

    <div class="relative h-[560px] md:h-[680px]">

        @foreach ($slides as $index => $slide)

            <div
                x-show="current === {{ $index }}"
                x-transition:enter="transition-opacity duration-700"
                x-transition:enter-start="opacity-0"
                x-transition:enter-end="opacity-100"
                x-transition:leave="transition-opacity duration-500"
                x-transition:leave-start="opacity-100"
                x-transition:leave-end="opacity-0"
                x-cloak
                class="absolute inset-0"
            >

                {{-- Background --}}
                <img
                    src="{{ $slide['image'] }}"
                    alt="{{ $slide['title'] }}"
                    class="h-full w-full object-cover"
                >

                {{-- Gradient overlay --}}
                <div
                    class="absolute inset-0 bg-gradient-to-r
                        from-black/80 via-black/35 to-transparent"
                ></div>

                {{-- Content --}}
                <div
                    class="absolute inset-0 flex items-center
                        px-8 md:px-20 lg:px-28"
                >
                    <div class="max-w-2xl">

                        <p
                            class="mb-5 text-xs font-medium uppercase
                                tracking-[0.35em] text-white/70"
                        >
                            {{ $slide['subtitle'] }}
                        </p>

                        <h1
                            class="max-w-xl text-5xl font-black
                                leading-[0.95] tracking-tight
                                uppercase md:text-7xl lg:text-8xl"
                        >
                            {{ $slide['title'] }}
                        </h1>

                        <p
                            class="mt-7 max-w-md text-sm leading-relaxed
                                text-white/80 md:text-base"
                        >
                            {{ $slide['description'] }}
                        </p>

                        <a
                            href="{{ $slide['url'] }}"
                            class="pill-button mt-8 bg-white text-black
                                hover:bg-neutral-200"
                        >
                            {{ $slide['button'] }}
                            <span aria-hidden="true">→</span>
                        </a>

                    </div>
                </div>
            </div>

        @endforeach

    </div>

    {{-- Controls --}}
    @if (count($slides) > 1)

        <button
            type="button"
            @click="previous()"
            aria-label="Предыдущий слайд"
            class="absolute left-4 top-1/2 z-10 flex h-11 w-11
                -translate-y-1/2 items-center justify-center
                rounded-full bg-white/90 text-2xl text-black
                transition hover:bg-white md:left-8"
        >
            ←
        </button>

        <button
            type="button"
            @click="next()"
            aria-label="Следующий слайд"
            class="absolute right-4 top-1/2 z-10 flex h-11 w-11
                -translate-y-1/2 items-center justify-center
                rounded-full bg-white/90 text-2xl text-black
                transition hover:bg-white md:right-8"
        >
            →
        </button>

        {{-- Indicators --}}
        <div
            class="absolute bottom-7 left-1/2 z-10 flex
                -translate-x-1/2 gap-2"
        >
            @foreach ($slides as $index => $slide)

                <button
                    type="button"
                    @click="goTo({{ $index }})"
                    :class="current === {{ $index }}
                        ? 'w-9 bg-white'
                        : 'w-5 bg-white/40'"
                    class="h-1.5 rounded-full transition-all duration-300"
                    aria-label="Перейти к слайду {{ $index + 1 }}"
                ></button>

            @endforeach
        </div>

        {{-- Counter --}}
        <div
            class="absolute right-8 top-8 z-10 hidden
                text-sm tracking-widest md:block"
        >
            <span x-text="String(current + 1).padStart(2, '0')"></span>
            /
            {{ str_pad(count($slides), 2, '0', STR_PAD_LEFT) }}
        </div>

    @endif

</section>