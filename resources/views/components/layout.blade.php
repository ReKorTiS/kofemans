@vite('resources/css/app.css')
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{$title}}</title>
</head>
<body class="flex flex-col h-full">
    <header class="grid grid-cols-[1fr_3fr_1fr] w-full bg-gray-700 text-white p-4 items-center">
        <h1 class="text-center text-xl font-medium py-1"><a href="{{route('home')}}">Кофеманы</a></h1>
        <nav class="flex flex-grow justify-center gap-x-8">
            @auth
            @if (Auth::user()->is_admin == '1')
            <a href="" class="hover:text-orange-300 transition">Пользователи</a>
            <a href="" class="hover:text-orange-300 transition">Товары</a>
            @endif
            <a href="" class="hover:text-orange-300 transition">Клиенты</a>
            <a href="" class="hover:text-orange-300 transition">Заказы</a>
            @endauth
        </nav>
        <div class="flex justify-center gap-x-8 items-center">
            @guest
                <a href="{{route('register')}}" class="hover:text-orange-300 transition">Регистрация</a>
                <a href="{{route('login')}}" class="hover:text-orange-300 transition">Вход</a>        
            @endguest
            @auth
                <a href="" class="hover:text-orange-300 transition">Аккаунт</a>
                <form action="{{route('logout')}}" method="POST">
                    @csrf
                    <button type="submit" class="hover:bg-red-800 transition py-1 px-3 bg-red-500 rounded text-white cursor-pointer">Выйти</button>
                </form>    
            @endauth
        </div>
    </header>
    <main class="flex-grow bg-gray-200">
        {{$slot}}
    </main>
    <footer class="bg-gray-700 text-white p-4 grid gap-y-4 w-full">
    <h1 class="text-center text-xl font-medium"><a href="{{route('home')}}">Кофеманы</a></h1>
        @auth
        <nav class="flex flex-grow justify-center gap-x-8">
            @if (Auth::user()->is_admin == '1')
            <a href="" class="hover:text-orange-300 transition">Пользователи</a>
            <a href="" class="hover:text-orange-300 transition">Товары</a>
            @endif
            <a href="" class="hover:text-orange-300 transition">Клиенты</a>
            <a href="" class="hover:text-orange-300 transition">Заказы</a>
        </nav>
        @endauth
    </footer>
</body>
</html>