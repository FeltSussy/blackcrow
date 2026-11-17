<x-public.layouts.app
    title="Blackcrow — профессиональные материалы для маникюра"
>

    {{-- Hero --}}
    <x-public.components.hero-slider :slides="$slides" />

    {{-- News --}}
    <section class="page-container mt-20">

        <div class="mb-10 flex flex-wrap items-center justify-between gap-5">

            <h2 class="section-heading">
                Новости
            </h2>

            <a
                href="/news"
                class="flex items-center gap-4 text-sm font-medium
                    transition-opacity hover:opacity-50"
            >
                Смотреть все новости
                <span class="text-xl">→</span>
            </a>

        </div>

        <div class="grid gap-5 md:grid-cols-2 lg:grid-cols-3">

            @foreach ($articles as $article)
                <x-public.components.news-card :article="$article" />
            @endforeach

        </div>

    </section>

    {{-- Products --}}
    <section class="page-container mt-24">

        <div class="mb-10 flex flex-wrap items-center justify-between gap-5">

            <h2 class="section-heading">
                Наша продукция
            </h2>

            <a
                href="/products"
                class="flex items-center gap-4 text-sm font-medium
                    transition-opacity hover:opacity-50"
            >
                Перейти в каталог
                <span class="text-xl">→</span>
            </a>

        </div>

        <div class="grid grid-cols-2 gap-3 md:gap-5 lg:grid-cols-4">

            @foreach ($products as $product)
                <x-public.components.product-card :product="$product" />
            @endforeach

        </div>

    </section>

</x-public.layouts.app>