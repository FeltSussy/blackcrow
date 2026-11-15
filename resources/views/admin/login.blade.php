<x-admin.layouts.guest title="Вход — Blackcrow">

    <main class="flex min-h-screen items-center justify-center px-5 py-12">

        <div class="w-full max-w-[440px]">

            {{-- Brand --}}
            <div class="mb-12 text-center">

                <a href="/" class="inline-block">
                    <span class="text-3xl font-black tracking-[-0.06em]">
                        BLACKCROW
                    </span>
                </a>

                <p class="mt-3 text-xs font-medium uppercase tracking-[0.25em] text-neutral-400">
                    Панель управления
                </p>

            </div>

            {{-- Login card --}}
            <div class="rounded-[28px] border border-neutral-200 bg-white p-8 shadow-sm sm:p-10">

                <div class="mb-8">

                    <h1 class="text-3xl font-bold tracking-tight">
                        Вход
                    </h1>

                </div>

                {{-- Login form --}}
                <div class="space-y-6">

                    <form
                        action="{{ route('admin.login.authenticate') }}"
                        method="POST"
                        class="space-y-6"
                    >
                        @csrf

                        {{-- Login --}}
                        <div>
                            <label
                                for="login"
                                class="mb-2 block text-sm font-semibold text-neutral-800"
                            >
                                Логин
                            </label>

                            <input
                                type="text"
                                id="login"
                                name="login"
                                value="{{ old('login') }}"
                                required
                                autofocus
                                autocomplete="username"
                                placeholder="Введите логин"
                                @class([
                                    'w-full rounded-xl border bg-neutral-50 px-4 py-3',
                                    'text-sm text-neutral-900 outline-none transition',
                                    'placeholder:text-neutral-400',
                                    'focus:border-neutral-900 focus:bg-white',
                                    'focus:ring-2 focus:ring-neutral-900/10',
                                    'border-red-500' => $errors->has('login'),
                                    'border-neutral-200' => !$errors->has('login'),
                                ])
                            >

                            @error('login')
                                <p class="mt-2 text-xs text-red-600">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        {{-- Password --}}
                        <div>
                            <label
                                for="password"
                                class="mb-2 block text-sm font-semibold text-neutral-800"
                            >
                                Пароль
                            </label>

                            <input
                                type="password"
                                id="password"
                                name="password"
                                required
                                autocomplete="current-password"
                                placeholder="Введите пароль"
                                @class([
                                    'w-full rounded-xl border bg-neutral-50 px-4 py-3',
                                    'text-sm text-neutral-900 outline-none transition',
                                    'placeholder:text-neutral-400',
                                    'focus:border-neutral-900 focus:bg-white',
                                    'focus:ring-2 focus:ring-neutral-900/10',
                                    'border-red-500' => $errors->has('password'),
                                    'border-neutral-200' => !$errors->has('password'),
                                ])
                            >

                            @error('password')
                                <p class="mt-2 text-xs text-red-600">
                                    {{ $message }}
                                </p>
                            @enderror
                        </div>

                        {{-- Submit --}}
                        <button
                            type="submit"
                            class="flex w-full items-center justify-center
                                rounded-xl bg-neutral-900 px-6 py-3.5
                                text-sm font-semibold text-white
                                transition-all duration-200
                                hover:bg-neutral-700
                                active:scale-[0.98]
                                focus-visible:outline-2
                                focus-visible:outline-offset-2
                                focus-visible:outline-neutral-900"
                        >
                            Войти
                            <span class="ml-2 text-lg">→</span>
                        </button>

                    </form>

                </div>

            </div>

            {{-- Copyright --}}
            <p class="mt-8 text-center text-xs text-neutral-400">
                © {{ date('Y') }} Blackcrow
            </p>

        </div>

    </main>

</x-admin.layouts.guest>