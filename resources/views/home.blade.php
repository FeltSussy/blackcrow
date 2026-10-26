@extends('layouts.app')

@section('title', 'Blackcrow — профессиональные материалы для маникюра')

@section('content')

@php
    $slides = [
        [
            'image' => asset('images/demo/hero-1.jpg'),
            'subtitle' => 'Новая коллекция',
            'title' => 'Эстетика в деталях',
            'description' => 'Профессиональные материалы для мастеров, вдохновлённые современным стилем.',
            'button' => 'Смотреть коллекцию',
            'url' => '/products',
        ],
        [
            'image' => asset('images/demo/hero-2.jpg'),
            'subtitle' => 'Blackcrow Professional',
            'title' => 'Создавай без границ',
            'description' => 'Материалы, которые помогают воплощать самые смелые идеи.',
            'button' => 'Наша продукция',
            'url' => '/products',
        ],
        [
            'image' => asset('images/demo/hero-3.jpg'),
            'subtitle' => 'Для профессионалов',
            'title' => 'Искусство в твоих руках',
            'description' => 'Продуманные решения для безупречного маникюра.',
            'button' => 'Узнать больше',
            'url' => '/information',
        ],
    ];

    $articles = [
        [
            'title' => 'Новая коллекция гель-лаков',
            'excerpt' => 'Представляем коллекцию глубоких оттенков, созданную для смелых и креативных мастеров.',
            'date' => '12 октября 2026',
            'image' => null,
            'url' => '/news/1',
        ],
        [
            'title' => 'Открытие в новом городе',
            'excerpt' => 'Теперь наши материалы доступны во Владивостоке. Приходите в гости и знакомьтесь с коллекцией лично.',
            'date' => '5 октября 2026',
            'image' => asset('images/demo/news-2.jpg'),
            'url' => '/news/2',
        ],
        [
            'title' => 'Как выбрать базовое покрытие',
            'excerpt' => 'Разбираем основные отличия баз, их свойства и рекомендации по применению.',
            'date' => '28 сентября 2026',
            'image' => asset('images/demo/news-3.jpg'),
            'url' => '/news/3',
        ],
    ];

    $products = [
        [
            'name' => 'Гель-лак Noir',
            'price' => 890,
            'image' => asset('images/demo/product-1.jpg'),
            'url' => '/products/1',
        ],
        [
            'name' => 'Гель-лак Nude',
            'price' => 890,
            'image' => asset('images/demo/product-2.jpg'),
            'url' => '/products/2',
        ],
        [
            'name' => 'Моделирующий гель',
            'price' => 1490,
            'image' => asset('images/demo/product-3.jpg'),
            'url' => '/products/3',
        ],
        [
            'name' => 'Набор кистей Pro',
            'price' => 1990,
            'image' => asset('images/demo/product-4.jpg'),
            'url' => '/products/4',
        ],
    ];
@endphp

{{-- Hero --}}
<x-hero-slider :slides="$slides" />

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
            <x-news-card :article="$article" />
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
            <x-product-card :product="$product" />
        @endforeach

    </div>

</section>

@endsection