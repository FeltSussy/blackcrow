<x-admin.layouts.app title="Новости — Blackcrow">

    {{-- Page heading --}}
    <div class="mb-8 flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">

        <div>
            <p class="mb-3 text-xs font-semibold uppercase tracking-[0.2em] text-neutral-400">
                Управление контентом
            </p>

            <h1 class="text-4xl font-black tracking-tight sm:text-5xl">
                Новости
            </h1>

            <p class="mt-3 text-sm text-neutral-500">
                Управление публикациями на сайте Blackcrow
            </p>
        </div>

        <a
            href="{{ route('admin.articles.create') }}"
            class="inline-flex shrink-0 items-center justify-center gap-3
                rounded-xl bg-neutral-900 px-6 py-3.5
                text-sm font-semibold text-white
                transition hover:bg-neutral-700"
        >
            <span class="text-xl leading-none">+</span>
            Создать новость
        </a>

    </div>

    {{-- Articles list --}}
    <div class="overflow-hidden rounded-[24px] border border-neutral-200 bg-white">

        {{-- List header --}}
        <div class="flex items-center justify-between border-b border-neutral-100 px-6 py-5 sm:px-8">

            <div>
                <h2 class="text-base font-bold tracking-tight">
                    Все публикации
                </h2>

                <p class="mt-1 text-xs text-neutral-400">
                    Всего новостей: {{ $articles->total() }}
                </p>
            </div>

        </div>

        @forelse ($articles as $article)

            <div class="group flex flex-col gap-5 border-b border-neutral-100
                        px-6 py-6 transition-colors hover:bg-neutral-50
                        sm:flex-row sm:items-center sm:px-8">

                {{-- Article image --}}
                <div class="h-36 w-full shrink-0 overflow-hidden rounded-2xl
                            bg-neutral-100 sm:h-24 sm:w-36">

                    @if ($article->image_path)
                        <img
                            src="{{ Storage::disk('public')->url($article->image_path) }}"
                            alt="{{ $article->title }}"
                            loading="lazy"
                            class="h-full w-full object-cover"
                        >
                    @else
                        <div class="flex h-full w-full items-center justify-center
                                    text-xs font-medium text-neutral-400">
                            Без изображения
                        </div>
                    @endif

                </div>

                {{-- Article information --}}
                <div class="min-w-0 flex-1">

                    <div class="mb-2 flex flex-wrap items-center gap-3">

                        <span class="text-xs font-medium text-neutral-400">
                            #{{ $article->id }}
                        </span>

                        <span class="h-1 w-1 rounded-full bg-neutral-300"></span>

                        <time
                            datetime="{{ $article->created_at?->toDateString() }}"
                            class="text-xs text-neutral-400"
                        >
                            {{ $article->created_at?->format('d.m.Y') }}
                        </time>

                    </div>

                    <h3 class="truncate text-lg font-bold tracking-tight text-neutral-900">
                        {{ $article->title }}
                    </h3>

                    @if ($article->content)
                        <p class="mt-2 line-clamp-2 text-sm leading-relaxed text-neutral-500">
                            {{ Str::limit(strip_tags($article->content), 160) }}
                        </p>
                    @endif

                </div>

                {{-- Actions --}}
                <div class="flex shrink-0 items-center gap-2 sm:ml-4">

                    <a
                        href="{{ route('admin.articles.edit', $article) }}"
                        class="inline-flex h-10 items-center justify-center
                            rounded-xl border border-neutral-200 px-4
                            text-sm font-medium text-neutral-700
                            transition hover:border-neutral-900
                            hover:bg-neutral-900 hover:text-white"
                    >
                        Изменить
                    </a>

                    <a
                        href="{{ route('admin.articles.show', $article) }}"
                        class="inline-flex h-10 w-10 items-center justify-center
                            rounded-xl border border-neutral-200
                            text-neutral-500 transition
                            hover:border-neutral-900 hover:text-black"
                        title="Просмотреть"
                        aria-label="Просмотреть новость"
                    >
                        <svg
                            class="h-5 w-5"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.7"
                            viewBox="0 0 24 24"
                        >
                            <path
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                d="M2.5 12s3.5-6 9.5-6 9.5 6 9.5 6-3.5 6-9.5 6-9.5-6-9.5-6z"
                            />
                            <circle cx="12" cy="12" r="2.5"/>
                        </svg>
                    </a>

                </div>

            </div>

        @empty

            {{-- Empty state --}}
            <div class="flex flex-col items-center justify-center px-6 py-20 text-center">

                <div class="mb-6 flex h-20 w-20 items-center justify-center
                            rounded-[24px] bg-neutral-100">

                    <svg
                        class="h-9 w-9 text-neutral-400"
                        fill="none"
                        stroke="currentColor"
                        stroke-width="1.5"
                        viewBox="0 0 24 24"
                    >
                        <rect x="3" y="4" width="18" height="16" rx="2"/>
                        <path d="M7 8h5M7 12h10M7 16h10"/>
                    </svg>

                </div>

                <h3 class="text-xl font-bold tracking-tight">
                    Новостей пока нет
                </h3>

                <p class="mt-3 max-w-sm text-sm leading-relaxed text-neutral-500">
                    Создайте первую публикацию, чтобы она появилась в списке.
                </p>

                <a
                    href="{{ route('admin.articles.create') }}"
                    class="mt-7 inline-flex items-center gap-2
                        rounded-xl bg-neutral-900 px-6 py-3
                        text-sm font-semibold text-white
                        transition hover:bg-neutral-700"
                >
                    <span class="text-lg">+</span>
                    Создать новость
                </a>

            </div>

        @endforelse

    </div>

    {{-- Pagination --}}
    @if ($articles->hasPages())

        <div class="mt-8 rounded-[20px] border border-neutral-200 bg-white px-6 py-5">

            {{ $articles->links('vendor.pagination.blackcrow') }}

        </div>

    @endif

</x-admin.layouts.app>