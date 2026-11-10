<footer
    class="mt-20 rounded-t-[36px] bg-[#0b0b0b]
        px-6 py-16 text-white md:px-14"
>
    <div class="mx-auto max-w-[1400px]">

        <div class="grid gap-12 md:grid-cols-2 lg:grid-cols-4">

            {{-- Brand --}}
            <div>
                <h2 class="text-2xl font-black tracking-tight">
                    BLACKCROW
                </h2>

                <p class="mt-5 max-w-xs text-sm leading-relaxed text-white/60">
                    Красота в твоих руках.
                    Профессиональные материалы для ногтевого сервиса.
                </p>
            </div>

            {{-- Navigation --}}
            <div>
                <h3 class="mb-5 font-semibold">
                    Навигация
                </h3>

                <div class="flex flex-col gap-3 text-sm text-white/60">
                    <a href="/" class="hover:text-white">Главная</a>
                    <a href="/news" class="hover:text-white">Новости</a>
                    <a href="/products" class="hover:text-white">Продукция</a>
                    <a href="/cities" class="hover:text-white">Города</a>
                </div>
            </div>

            {{-- Information --}}
            <div>
                <h3 class="mb-5 font-semibold">
                    Информация
                </h3>

                <div class="flex flex-col gap-3 text-sm text-white/60">
                    <a href="/information" class="hover:text-white">
                        О бренде
                    </a>

                    <a href="/information" class="hover:text-white">
                        Контакты
                    </a>

                    <a href="/information" class="hover:text-white">
                        Сотрудничество
                    </a>
                </div>
            </div>

            {{-- Contacts --}}
            <div>
                <h3 class="mb-5 font-semibold">
                    Оставайтесь на связи
                </h3>

                <p class="text-sm leading-relaxed text-white/60">
                    Следите за новостями, коллекциями
                    и обновлениями продукции.
                </p>

                <a
                    href="/information"
                    class="pill-button mt-6 border border-white/30
                        text-white hover:bg-white hover:text-black"
                >
                    Связаться с нами
                    <span>↗</span>
                </a>
            </div>

        </div>

        <div
            class="mt-16 flex flex-col justify-between gap-5
                border-t border-white/15 pt-7
                text-xs text-white/40 md:flex-row"
        >
            <p>© {{ date('Y') }} Blackcrow. Все права защищены.</p>

            <p>Профессиональные материалы для nail-индустрии.</p>
        </div>

    </div>
</footer>