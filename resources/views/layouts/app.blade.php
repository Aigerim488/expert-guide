<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>BishHomes - @yield('title', 'Главная')</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        /* Общие стили */
        body {
            margin: 0;
            font-family: sans-serif;
            background-color: #f9fafb;
        }

        /* Главное меню */
        nav {
            position: relative;
            z-index: 50;
        }

        /* Подменю — одно на все, фиксировано */
        .mega-menu {
            position: absolute;
            left: 0;
            top: 100%;
            width: 100%;
            height: 320px;
            background: white;
            box-shadow: 0 6px 16px rgba(0,0,0,0.1);
            border-top: 1px solid #e5e7eb;
            display: none;
            justify-content: center;
            align-items: flex-start;
            padding-top: 40px;
            transition: opacity 0.25s ease, visibility 0.25s ease;
        }

        .mega-menu.active {
            display: flex;
        }

        /* Центровка контента подменю */
        .mega-menu-content {
            width: 1200px;
            display: flex;
            justify-content: center;
            gap: 80px;
        }

        .mega-section {
            min-width: 200px;
        }

        .mega-section h4 {
            font-weight: bold;
            color: #1f2937;
            margin-bottom: 10px;
        }

        .mega-section a {
            display: block;
            color: #374151;
            text-decoration: none;
            margin-bottom: 6px;
            transition: color 0.2s;
        }

        .mega-section a:hover {
            color: #1d4ed8;
        }

        /* Кнопки меню */
        .menu-btn {
            padding: 10px 20px;
            font-weight: 600;
            color: #374151;
            border-radius: 6px;
            transition: all 0.2s;
            border: none;
            background: none;
            cursor: pointer;
        }

        .menu-btn:hover,
        .menu-btn.active {
            background-color: #eff6ff;
            color: #1d4ed8;
        }
    </style>
    @stack('styles')
</head>
<body>

<!-- Верхняя панель -->
<header class="bg-gray-800 text-white">
    <div class="container mx-auto flex justify-between items-center py-2 px-6">
        <a href="{{ route('home') }}" class="font-bold text-xl bg-blue-700 px-4 py-2 rounded-full shadow">BishHomes</a>
        <div class="flex items-center space-x-4">
            <a href="{{ route('properties.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded">
                Разместить объявление
            </a>
            <a href="{{ route('member.login') }}">Войти</a>
        </div>
    </div>
</header>

<!-- Главное меню -->
<nav class="bg-white shadow">
    <div class="container mx-auto flex justify-center space-x-6 py-4 relative">
        <button class="menu-btn" data-menu="sale">ПРОДАЖА</button>
        <button class="menu-btn" data-menu="rent">АРЕНДА</button>
        <button class="menu-btn" data-menu="newbuild">НОВОСТРОЙКИ</button>
        <button class="menu-btn" data-menu="houses">ДОМА И УЧАСТКИ</button>
        <button class="menu-btn" data-menu="commercial">КОММЕРЧЕСКАЯ</button>
        <button class="menu-btn" data-menu="realtors">РИЕЛТОРЫ</button>
    </div>

    <!-- Подменю (одно общее) -->
    <div class="mega-menu" id="megaMenu">
        <div class="mega-menu-content" id="menuContent"></div>
    </div>
</nav>

<!-- Main content -->
<main class="min-h-[60vh]">
    @yield('content')
</main>

<!-- Футер -->
<footer class="bg-gray-900 text-white mt-10">
    <div class="container mx-auto px-6 py-10 flex flex-col md:flex-row justify-between items-center space-y-6 md:space-y-0">
        <div class="text-center md:text-left">
            <h4 class="font-bold mb-2">© 2025 BishHomes</h4>
            <p>720044, Кыргызстан, г. Бишкек</p>
            <p>пр. Ч. Айтматова, 50</p>
            <p>Контакты: +996333020230, +996700333230</p>
        </div>

        <div class="flex flex-col items-center space-y-2">
            <div class="flex space-x-4">
                <a href="#" class="hover:underline">Продажа</a>
                <a href="#" class="hover:underline">Аренда</a>
                <a href="#" class="hover:underline">Новостройки</a>
                <a href="#" class="hover:underline">Дома и Участки</a>
                <a href="#" class="hover:underline">Коммерческая</a>
                <a href="#" class="hover:underline">Риелторы</a>
            </div>
        </div>
        
        <div class="mt-6 border-t pt-4 flex justify-center gap-6 text-xl">
            <!-- YouTube -->
            <a href="https://www.youtube.com/channel/UCvk3xGUIThJMfKwZyNI8Krw"
               target="_blank"
               class="text-red-600 hover:text-red-700">
                <i class="fab fa-youtube"></i>
            </a>

            <!-- Instagram -->
            <a href="https://www.instagram.com/house_kg/"
               target="_blank"
               class="text-pink-500 hover:text-pink-600">
                <i class="fab fa-instagram"></i>
            </a>

            <!-- Telegram -->
            <a href="https://t.me/house_kg_official"
               target="_blank"
               class="text-blue-500 hover:text-blue-600">
                <i class="fab fa-telegram"></i>
            </a>
        </div>

        <div class="text-center md:text-right">
            <ul>
                <li><a href="#" class="hover:underline">О Компании</a></li>
                <li><a href="#" class="hover:underline">Контакты</a></li>
                <li><a href="#" class="hover:underline">Новости</a></li>
                <li>
                    <a href="{{ route('contact') }}" class="hover:underline">Обратная связь</a>
                </li>
            </ul>
        </div>
    </div>
</footer>

<script>
    // URL для каждой подкатегории
    const urls = {
        "Квартиры": "/sale/kvartiry",
        "Новостройки": "/sale/novostroyki",
        "Вторичка": "/sale/vtorichka",
        "Комнаты": "/sale/komnaty",
        "Дома": "/sale/doma",
        "Дома и коттеджи": "/sale/doma-kottedzhi",
        "Участки": "/sale/uchastki",
        "Офисы": "/sale/ofisy",
        "Склады": "/sale/sklady",
        "Коммерческая": "/sale/kommercheskaya",
        "Коворкинг": "/sale/kovorking",
        "Жилые комплексы": "/sale/zhilye-kompleksy",
        "Застройщики": "/sale/zastroishchiki",
        "Таунхаусы": "/sale/taunhausy",
        "Торговые помещения": "/sale/torgovye-pomescheniya",
        "Производственные": "/sale/proizvodstvennye",
        "Готовый бизнес": "/sale/gotovy-biznes",
        "Агентства": "/realtors/agencies",
        "Застройщики": "/realtors/builders"
    };

    const menus = {
        sale: [
            {title: "Квартиры", links: ["Новостройки", "Вторичка", "Комнаты"]},
            {title: "Дома и участки", links: ["Дома и коттеджи", "Участки"]},
            {title: "Коммерческая", links: ["Офисы", "Склады"]}
        ],
        rent: [
            {title: "Жилая аренда", links: ["Квартиры", "Комнаты", "Дома"]},
            {title: "Коммерческая аренда", links: ["Офисы", "Коворкинги", "Склады"]}
        ],
        newbuild: [
            {title: "Новостройки", links: ["Жилые комплексы", "Застройщики"]}
        ],
        houses: [
            {title: "Дома и участки", links: ["Дома", "Участки", "Таунхаусы"]}
        ],
        commercial: [
            {title: "Аренда", links: ["Офисы", "Склады", "Торговые помещения", "Производственные"]},
            {title: "Продажа", links: ["Офисы", "Склады", "Торговые помещения", "Готовый бизнес"]}
        ],
        realtors: [
            {title: "Риелторы", links: ["Агентства", "Застройщики"]}
        ]
    };

    const buttons = document.querySelectorAll('.menu-btn');
    const megaMenu = document.getElementById('megaMenu');
    const menuContent = document.getElementById('menuContent');

    buttons.forEach(btn => {
        btn.addEventListener('mouseenter', () => {
            const menuKey = btn.dataset.menu;
            const data = menus[menuKey];
            if (!data) return;

            // Очистка старого контента
            menuContent.innerHTML = '';

            // Создание нового содержимого
            data.forEach(section => {
                const sec = document.createElement('div');
                sec.classList.add('mega-section');

                sec.innerHTML = `
                    <h4>${section.title}</h4>
                    ${section.links
                        .map(l => `<a href="${urls[l] ?? '#'}">${l}</a>`)
                        .join('')}
                `;
                menuContent.appendChild(sec);
            });

            // Показать меню
            megaMenu.classList.add('active');
        });
    });

    // Скрытие при уходе курсора с навигации
    document.querySelector('nav').addEventListener('mouseleave', () => {
        megaMenu.classList.remove('active');
    });

    // Скрытие при клике вне меню
    document.addEventListener('click', function(e) {
        if (!e.target.closest('nav')) {
            megaMenu.classList.remove('active');
        }
    });
</script>

@stack('scripts')
</body>
</html>