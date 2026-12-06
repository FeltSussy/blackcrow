<x-admin.layouts.app title="Создание новости — Blackcrow">

    <div class="mx-auto max-w-6xl">

        {{-- Navigation --}}
        <div class="mb-8">
            <a
                href="{{ route('admin.articles.index') }}"
                class="inline-flex items-center gap-2 text-sm font-medium
                    text-neutral-500 transition hover:text-neutral-900"
            >
                <span>←</span>
                Вернуться к новостям
            </a>
        </div>

        {{-- Heading --}}
        <div class="mb-10">
            <p class="mb-3 text-xs font-semibold uppercase
                    tracking-[0.2em] text-neutral-400">
                Управление контентом
            </p>

            <h1 class="text-4xl font-black tracking-tight sm:text-5xl">
                Создание новости
            </h1>

            <p class="mt-4 text-sm text-neutral-500">
                Подготовьте публикацию для сайта Blackcrow.
            </p>
        </div>

        <form
            id="article-create-form"
            action="{{ route('admin.articles.store') }}"
            method="POST"
            enctype="multipart/form-data"
            class="space-y-8"
        >
            @csrf

            {{-- Main information --}}
            <section class="rounded-[24px] border border-neutral-200 bg-white p-6 sm:p-8">

                <div class="mb-8">
                    <h2 class="text-xl font-bold tracking-tight">
                        Основная информация
                    </h2>

                    <p class="mt-2 text-sm text-neutral-500">
                        Укажите название и содержание новости.
                    </p>
                </div>

                {{-- Title --}}
                <div class="mb-8">
                    <label
                        for="title"
                        class="mb-3 block text-sm font-semibold text-neutral-800"
                    >
                        Название новости
                        <span class="text-red-500">*</span>
                    </label>

                    <input
                        id="title"
                        type="text"
                        name="title"
                        value="{{ old('title') }}"
                        placeholder="Например: Новая коллекция Blackcrow"
                        required
                        maxlength="255"
                        class="w-full rounded-xl border border-neutral-200
                            bg-neutral-50 px-5 py-4 text-sm
                            text-neutral-900 outline-none transition
                            placeholder:text-neutral-400
                            focus:border-neutral-900 focus:bg-white"
                    >

                    @error('title')
                        <p class="mt-2 text-xs text-red-600">
                            {{ $message }}
                        </p>
                    @enderror
                </div>

                {{-- Content --}}
                <div>
                    <div class="mb-3 flex flex-wrap items-center justify-between gap-3">
                        <label class="text-sm font-semibold text-neutral-800">
                            Содержание новости
                            <span class="text-red-500">*</span>
                        </label>

                        <span class="text-xs text-neutral-400">
                            Визуальный редактор / Markdown
                        </span>
                    </div>

                    <div
                        id="article-editor"
                        class="overflow-hidden rounded-xl border border-neutral-200"
                    ></div>

                    <textarea
                        id="article-content"
                        name="content"
                        class="hidden"
                    >{{ old('content') }}</textarea>

                    @error('content')
                        <p class="mt-2 text-xs text-red-600">
                            {{ $message }}
                        </p>
                    @enderror

                    <p class="mt-3 text-xs leading-relaxed text-neutral-400">
                        Используйте визуальный редактор для обычного текста
                        или переключитесь в Markdown для расширенного форматирования.
                    </p>
                </div>

            </section>

            {{-- Images --}}
            <section
                x-data="{
                    files: [],
                    cover: 0,

                    addFiles(event) {
                        const incoming = Array.from(event.target.files);

                        this.files.push(...incoming);

                        this.syncInput();
                    },

                    removeFile(index) {
                        this.files.splice(index, 1);

                        if (this.cover === index) {
                            this.cover = 0;
                        } else if (this.cover > index) {
                            this.cover--;
                        }

                        this.syncInput();
                    },

                    syncInput() {
                        const transfer = new DataTransfer();

                        this.files.forEach(file => transfer.items.add(file));

                        this.$refs.fileInput.files = transfer.files;
                    },

                    preview(file) {
                        return URL.createObjectURL(file);
                    }
                }"
                class="rounded-[24px] border border-neutral-200 bg-white p-6 sm:p-8"
            >

                <div class="mb-8">
                    <h2 class="text-xl font-bold tracking-tight">
                        Фотографии
                    </h2>

                    <p class="mt-2 text-sm leading-relaxed text-neutral-500">
                        Добавьте фотографии к новости.
                        Одну из них можно выбрать в качестве обложки.
                    </p>
                </div>

                {{-- Upload area --}}
                <label
                    for="article-images"
                    class="flex cursor-pointer flex-col items-center
                        justify-center rounded-[20px] border-2
                        border-dashed border-neutral-200
                        bg-neutral-50 px-6 py-12 text-center
                        transition hover:border-neutral-400
                        hover:bg-neutral-100"
                >
                    <div
                        class="mb-5 flex h-16 w-16 items-center justify-center
                            rounded-2xl bg-white shadow-sm"
                    >
                        <svg
                            class="h-8 w-8 text-neutral-500"
                            fill="none"
                            stroke="currentColor"
                            stroke-width="1.5"
                            viewBox="0 0 24 24"
                        >
                            <rect x="3" y="3" width="18" height="18" rx="2"/>
                            <circle cx="8.5" cy="8.5" r="1.5"/>
                            <path d="m21 15-5-5L5 21"/>
                        </svg>
                    </div>

                    <span class="text-sm font-semibold text-neutral-900">
                        Нажмите, чтобы выбрать фотографии
                    </span>

                    <span class="mt-2 text-xs text-neutral-400">
                        JPG, PNG, WebP
                    </span>

                    <input
                        id="article-images"
                        x-ref="fileInput"
                        type="file"
                        name="images[]"
                        accept="image/jpeg,image/png,image/webp"
                        multiple
                        class="sr-only"
                        @change="addFiles($event)"
                    >
                </label>

                {{-- Image previews --}}
                <div
                    x-show="files.length > 0"
                    x-cloak
                    class="mt-8"
                >
                    <div class="mb-5 flex items-center justify-between">
                        <h3 class="text-sm font-semibold text-neutral-900">
                            Выбранные фотографии
                        </h3>

                        <span
                            class="text-xs text-neutral-400"
                            x-text="files.length + ' файлов'"
                        ></span>
                    </div>

                    <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 lg:grid-cols-4">

                        <template x-for="(file, index) in files" :key="file.name + index">

                            <div class="group relative">

                                <div class="aspect-square overflow-hidden rounded-2xl bg-neutral-100">
                                    <img
                                        :src="preview(file)"
                                        :alt="file.name"
                                        class="h-full w-full object-cover"
                                    >
                                </div>

                                {{-- Remove --}}
                                <button
                                    type="button"
                                    @click="removeFile(index)"
                                    class="absolute right-2 top-2 flex h-8 w-8
                                        items-center justify-center rounded-full
                                        bg-white text-sm font-bold text-neutral-800
                                        shadow-sm transition hover:bg-red-50
                                        hover:text-red-600"
                                    aria-label="Удалить фотографию"
                                >
                                    ×
                                </button>

                                {{-- Cover selector --}}
                                <label class="mt-3 flex cursor-pointer items-center gap-2">
                                    <input
                                        type="radio"
                                        name="cover_index"
                                        :value="index"
                                        x-model.number="cover"
                                        class="accent-neutral-900"
                                    >

                                    <span class="text-xs font-medium text-neutral-600">
                                        Обложка
                                    </span>
                                </label>

                                <p
                                    class="mt-2 truncate text-xs text-neutral-400"
                                    x-text="file.name"
                                ></p>

                            </div>

                        </template>

                    </div>
                </div>

                @error('images')
                    <p class="mt-3 text-xs text-red-600">
                        {{ $message }}
                    </p>
                @enderror

                @error('images.*')
                    <p class="mt-2 text-xs text-red-600">
                        {{ $message }}
                    </p>
                @enderror
            </section>

            {{-- Actions --}}
            <div class="flex flex-col-reverse items-center justify-end gap-3 sm:flex-row">

                <a
                    href="{{ route('admin.articles.index') }}"
                    class="inline-flex w-full items-center justify-center
                        rounded-xl border border-neutral-200 bg-white
                        px-7 py-3.5 text-sm font-semibold text-neutral-700
                        transition hover:border-neutral-400 sm:w-auto"
                >
                    Отмена
                </a>

                <button
                    type="submit"
                    class="inline-flex w-full items-center justify-center
                        gap-3 rounded-xl bg-neutral-900 px-8 py-3.5
                        text-sm font-semibold text-white
                        transition hover:bg-neutral-700 sm:w-auto"
                >
                    Создать новость
                    <span class="text-lg">→</span>
                </button>

            </div>

        </form>

    </div>

</x-admin.layouts.app>