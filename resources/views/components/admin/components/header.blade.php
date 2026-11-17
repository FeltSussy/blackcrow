<header
    class="flex h-20 shrink-0 items-center justify-between
        border-b border-neutral-200 bg-white px-6 lg:px-10"
>
    {{-- Page title --}}
    <div>
        <span class="text-xs font-medium uppercase tracking-[0.2em] text-neutral-400">
            BLACKCROW / ADMIN
        </span>
    </div>

    {{-- Manager --}}
    <div class="flex items-center gap-5">

        <div class="hidden text-right sm:block">
            <p class="text-sm font-semibold text-neutral-900">
                {{ Auth::user()?->name }}
            </p>

            <p class="mt-1 text-xs text-neutral-400">
                Панель управления
            </p>
        </div>

        {{-- Avatar --}}
        <div
            class="flex h-10 w-10 items-center justify-center
                rounded-full bg-neutral-900 text-sm font-bold text-white"
        >
            {{ mb_strtoupper(mb_substr(Auth::user()?->name ?? 'M', 0, 1)) }}
        </div>

        <div class="h-7 w-px bg-neutral-200"></div>

        {{-- Logout --}}
        <form
            action="{{ route('admin.logout') }}"
            method="POST"
        >
            @csrf

            <button
                type="submit"
                class="rounded-xl border border-neutral-200 px-4 py-2.5
                    text-sm font-medium text-neutral-600
                    transition hover:border-neutral-900
                    hover:bg-neutral-900 hover:text-white"
            >
                Выйти
            </button>
        </form>

    </div>
</header>