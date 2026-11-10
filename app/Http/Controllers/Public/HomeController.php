<?php

namespace App\Http\Controllers\Public;

use App\Models\Article;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;

class HomeController extends Controller
{
    public function index()
    {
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

        // $articles = [
        //     [
        //         'title' => 'Новая коллекция гель-лаков',
        //         'fragment' => 'Представляем коллекцию глубоких оттенков, созданную для смелых и креативных мастеров.',
        //         'date' => '12 октября 2026',
        //         'image' => null,
        //         'url' => '/news/1',
        //     ],
        //     [
        //         'title' => 'Открытие в новом городе',
        //         'fragment' => 'Теперь наши материалы доступны во Владивостоке. Приходите в гости и знакомьтесь с коллекцией лично.',
        //         'date' => '5 октября 2026',
        //         'image' => asset('images/demo/news-2.jpg'),
        //         'url' => '/news/2',
        //     ],
        //     [
        //         'title' => 'Как выбрать базовое покрытие',
        //         'fragment' => 'Разбираем основные отличия баз, их свойства и рекомендации по применению.',
        //         'date' => '28 сентября 2026',
        //         'image' => asset('images/demo/news-3.jpg'),
        //         'url' => '/news/3',
        //     ],
        // ];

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

        $articles = Article::latest()
            ->limit(3)
            ->get();

        return view('public.home', compact('slides', 'articles', 'products'));
    }
}
