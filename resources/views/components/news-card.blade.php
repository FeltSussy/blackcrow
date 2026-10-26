@props(['article'])

@php
    $hasImage = !empty($article['image']);
    $hasText = !empty($article['excerpt']);
@endphp

<article
    class="group flex h-full flex-col overflow-hidden rounded-[24px]
        bg-white transition-transform duration-300
        hover:-translate-y-1"
>
    <a href="{{ $article['url'] }}" class="flex h-full flex-1 flex-col">

        @if ($hasImage)
            <div class="aspect-[16/9] overflow-hidden bg-neutral-100">
                <img
                    src="{{ $article['image'] }}"
                    alt=""
                    loading="lazy"
                    class="h-full w-full object-cover transition-transform duration-500 group-hover:scale-105"
                >
            </div>
        @endif

        <div class="flex flex-1 flex-col p-6">

            <time class="text-xs text-neutral-500">
                {{ $article['date'] }}
            </time>

            <h3
                @class([
                    'mt-3 font-bold tracking-tight',
                    'text-xl' => $hasImage,
                    'text-3xl leading-tight' => !$hasImage,
                ])
            >
                {{ $article['title'] }}
            </h3>

            @if ($hasText)
                <p class="mt-4 text-sm leading-relaxed text-neutral-600">
                    {{ \Illuminate\Support\Str::limit($article['excerpt'], 160) }}
                </p>
            @endif

            <div class="mt-auto flex justify-end pt-6">
                <span
                    class="flex h-10 w-10 items-center justify-center rounded-full
                        border border-neutral-200 text-xl transition-colors
                        group-hover:bg-black group-hover:text-white"
                >
                    →
                </span>
            </div>

        </div>
    </a>
</article>