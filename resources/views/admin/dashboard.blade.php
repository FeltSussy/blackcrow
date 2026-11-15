<x-admin.layouts.app title="Dashboard — Blackcrow">

    {{-- Heading --}}
    <div class="mb-10">

        <p class="mb-3 text-xs font-semibold uppercase tracking-[0.2em] text-neutral-400">
            Панель управления
        </p>

        <h1 class="text-4xl font-black tracking-tight sm:text-5xl">
            Dashboard
        </h1>

        <p class="mt-4 text-sm leading-relaxed text-neutral-500">
            Добро пожаловать в административную панель Blackcrow.
            Выберите нужный раздел в боковом меню.
        </p>

    </div>

    {{-- Welcome card --}}
    <div class="rounded-[28px] border border-neutral-200 bg-white p-8 sm:p-10">

        <div class="flex flex-col gap-6 sm:flex-row sm:items-center sm:justify-between">

            <div>
                <p class="text-xs font-semibold uppercase tracking-[0.2em] text-neutral-400">
                    Рабочее пространство
                </p>

                <h2 class="mt-3 text-2xl font-bold tracking-tight">
                    С возвращением, {{ Auth::user()?->name }}!
                </h2>

                <p class="mt-3 max-w-xl text-sm leading-relaxed text-neutral-500">
                    Управляйте новостями, продукцией, городами
                    и содержимым главной страницы из единой панели.
                </p>
            </div>

            <a
                href="{{ route('admin.articles.index') }}"
                class="inline-flex shrink-0 items-center justify-center
                    gap-3 rounded-xl bg-neutral-900 px-6 py-3.5
                    text-sm font-semibold text-white
                    transition hover:bg-neutral-700"
            >
                Перейти к новостям
                <span class="text-lg">→</span>
            </a>

        </div>

    </div>

</x-admin.layouts.app>