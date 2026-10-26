@props(['product'])

<article class="group card-surface p-2">

    <a href="{{ $product['url'] }}" class="block">

        <div
            class="relative aspect-square overflow-hidden
                rounded-[20px] bg-neutral-100"
        >
            <img
                src="{{ $product['image'] }}"
                alt="{{ $product['name'] }}"
                loading="lazy"
                class="h-full w-full object-cover
                    transition-transform duration-500
                    group-hover:scale-105"
            >
        </div>

        <div class="px-3 pb-3 pt-5">

            <h3 class="text-sm font-semibold md:text-base">
                {{ $product['name'] }}
            </h3>

            <div class="mt-3 flex items-center justify-between">

                <span class="text-lg font-bold">
                    {{ number_format($product['price'], 0, ',', ' ') }} ₽
                </span>

                <span
                    class="flex h-9 w-9 items-center justify-center
                        rounded-full transition-colors
                        group-hover:bg-black group-hover:text-white"
                >
                    →
                </span>

            </div>

        </div>

    </a>

</article>