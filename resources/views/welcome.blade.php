<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    @vite('resources/css/app.css')
</head>
<body class="bg-blue-300">
    <header class="grid md:grid-cols-3 py-5 px-[2%] text-center bg-white items-center gap-y-4">
        <h1 class="text-2xl text-blue-600 font-medium"><a href="">Кофеманы</a></h1>
        <nav class="grid justify-center">
            <ul class="flex gap-4 flex-wrap gap-y-2">
                <li><a href="" class="hover:bg-gray-200 hover:text-blue-600 px-4 py-2 rounded transition">Товары</a></li>
                <li><a href="" class="hover:bg-gray-200 hover:text-blue-600 px-4 py-2 rounded transition">Пользователи</a></li>
                <li><a href="" class="hover:bg-gray-200 hover:text-blue-600 px-4 py-2 rounded transition">Клиенты</a></li>
                <li><a href="" class="hover:bg-gray-200 hover:text-blue-600 px-4 py-2 rounded transition">Заказы</a></li>
            </ul>
        </nav>
        <ul class="flex gap-4 justify-center flex-wrap gap-y-2">
            <li><a href="" class="hover:bg-gray-200 hover:text-blue-600 px-4 py-2 rounded transition">Регистрация</a></li>
            <li><a href="" class="hover:bg-gray-200 hover:text-blue-600 px-4 py-2 rounded transition">Вход</a></li>
            <li><a href="" class="hover:bg-red-700 text-white bg-red-500 px-4 py-2 rounded transition">Выйти</a></li>
        </ul>
    </header>
    <main class="grid gap-y-2">
        <section class="grid">
            <div class="flex text-center py-4 justify-center">
                 <h2 class="py-4 px-6 text-2xl font-medium bg-blue-600 text-white rounded w-2/3 md:w-1/2 ">Статистика продаж за период: с 10.01.2026 по 13.01.2026</h2>
            </div>
            <div class="grid gap-y-4 md:flex justify-center p-4 text-center gap-x-8">
                <article class="bg-white py-8 text-center px-4 md:w-1/3 rounded">
                    <h3 class="text-2xl text-blue-600">Общее количество заказов</h3>
                    <p class="text-4xl font-medium py-1">20</p>
                </article>
                <article class="bg-white py-8 text-center px-4 md:w-1/3 rounded">
                    <h3 class="text-2xl text-blue-600 ">Общая сумма заказов</h3>
                    <p class="text-4xl font-medium py-1">60000 ₽</p>
                </article>
            </div>
        </section>
        <section class="grid">
            <div class="grid md:flex items-center justify-center gap-y-6 p-4 text-center gap-x-8">
                <article class="bg-white py-8 md:w-1/3 rounded h-full">
                    <div class="flex flex-col gap-y-4 px-6">
                        <h3 class="text-2xl text-blue-600 h-15">Количество заказов по покупателям</h3>
                        <hr>    
                        <ul class="grid grid-cols-3 justify-center bg-blue-600 text-white py-3 text-center px-4 rounded font-bold ">
                            <li>Пользователь</li>
                            <li>Email</li>
                            <li>Количество</li>
                        </ul>
            <!--Тестовые пользователи-->
                        <div class="grid gap-y-4">
                            <ul class="grid grid-cols-3 justify-center text-center px-4 border-b pb-4 border-gray-300 ">
                                <li>Иванов И.А.</li>
                                <li>ivanov.ia@mail.ru</li>
                                <li>2</li>
                            </ul>
                            <ul class="grid grid-cols-3 justify-center text-center px-4 border-b pb-4 border-gray-300">
                                <li>Иванов И.А.</li>
                                <li>ivanov.ia@mail.ru</li>
                                <li>2</li>
                            </ul> 
                            <ul class="grid grid-cols-3 justify-center text-center px-4 border-b pb-4 border-gray-300">
                                <li>Иванов И.А.</li>
                                <li>ivanov.ia@mail.ru</li>
                                <li>2</li>
                            </ul> 
                            <ul class="grid grid-cols-3 justify-center text-center px-4 border-b pb-4 border-gray-300">
                                <li>Иванов И.А.</li>
                                <li>ivanov.ia@mail.ru</li>
                                <li>2</li>
                            </ul>                          
                            <ul class="grid grid-cols-3 justify-center text-center px-4">
                                <li>Иванов И.А.</li>
                                <li>ivanov.ia@mail.ru</li>
                                <li>2</li>
                            </ul> 
                        </div>
                    </div>
                </article>
                <article class="bg-white py-8 text-center md:w-1/3 rounded h-full">
                    <div class="flex flex-col gap-y-4 px-6">
                        <h3 class="text-2xl text-blue-600 h-15">Сумма заказов по покупателям</h3>
                        <hr>    
                        <ul class="grid grid-cols-3 justify-center bg-blue-600 text-white py-3 text-center px-4 rounded font-bold">
                            <li>Пользователь</li>
                            <li>Email</li>
                            <li>Сумма</li>
                        </ul>
            <!--Тестовые пользователи-->
                        <div class="grid gap-y-4">
                            <ul class="grid grid-cols-3 justify-center text-center px-4 border-b pb-4 border-gray-300">
                                <li>Иванов И.А.</li>
                                <li>ivanov.ia@mail.ru</li>
                                <li class="text-green-600 font-bold">3000 ₽</li>
                            </ul>
                            <ul class="grid grid-cols-3 justify-center text-center px-4 border-b pb-4 border-gray-300">
                                <li>Иванов И.А.</li>
                                <li>ivanov.ia@mail.ru</li>
                                <li class="text-green-600 font-bold">3000 ₽</li>
                            </ul> 
                            <ul class="grid grid-cols-3 justify-center text-center px-4 border-b pb-4 border-gray-300">
                                <li>Иванов И.А.</li>
                                <li>ivanov.ia@mail.ru</li>
                                <li class="text-green-600 font-bold">3000 ₽</li>
                            </ul> 
                            <ul class="grid grid-cols-3 justify-center text-center px-4 border-b pb-4 border-gray-300">
                                <li>Иванов И.А.</li>
                                <li>ivanov.ia@mail.ru</li>
                                <li class="text-green-600 font-bold">3000 ₽</li>
                            </ul>                          
                            <ul class="grid grid-cols-3 justify-center text-center px-4">
                                <li>Иванов И.А.</li>
                                <li>ivanov.ia@mail.ru</li>
                                <li class="text-green-600 font-bold">3000 ₽</li>
                            </ul> 
                        </div>
                    </div>
                </article>
    </main>
</body>
</html>