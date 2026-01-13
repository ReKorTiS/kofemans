<x-layout>
<x-slot:title>Кофеманы - регистрация</x-slot:title>
<section class="h-full">
    <div class="grid justify-center h-full items-center">
        <form action="{{route('authRegister')}}" method="POST" class="grid border rounded p-4 gap-y-4 bg-white ">
            @csrf
            <h1 class="text-3xl font-medium text-center">Регистрация</h1>
            <div class="grid grid-cols-2 items-center">
                <label for="firstname" class="text-xl">Имя</label>
                <input type="text" id="firstname" name="firstname" class="p-2 bg-blue-100 rounded">
                @error('firstname')
                <span class="text-red-400">{{$message}}</span>
                @enderror
            </div>
            <div class="grid grid-cols-2 items-center">
                <label for="lastname" class="text-xl">Фамилия</label>
                <input type="text" id="lastname" name="lastname" class="p-2 bg-blue-100 rounded">
                @error('lastname')
                <span class="text-red-400">{{$message}}</span>
                @enderror
            </div>
            <div class="grid grid-cols-2 items-center">
                <label for="patronymic" class="text-xl">Отчество</label>
                <input type="text" id="patronymic" name="patronymic" class="p-2 bg-blue-100 rounded">
                @error('patronymic')
                <span class="text-red-400">{{$message}}</span>
                @enderror
            </div>
            <div class="grid grid-cols-2 items-center">
                <label for="email" class="text-xl">Почта</label>
                <input type="email" id="email" name="email" class="p-2 bg-blue-100 rounded">
                @error('email')
                <span class="text-red-400">{{$message}}</span>
                @enderror
            </div>
            <div class="grid grid-cols-2 items-center">
                <label for="login" class="text-xl">Логин</label>
                <input type="text" id="login" name="login" class="p-2 bg-blue-100 rounded">
                @error('login')
                <span class="text-red-400">{{$message}}</span>
                @enderror
            </div>
            <div class="grid grid-cols-2 items-center">
                <label for="password" class="text-xl">Пароль</label>
                <input type="password" id="password" name="password" class="p-2 bg-blue-100 rounded">
                @error('password')
                <span class="text-red-400">{{$message}}</span>
                @enderror
            </div>
            <button class="p-2 bg-gray-700 text-white rounded hover:bg-gray-300 border border-gray-700 cursor-pointer hover:text-black">Зарегистрироваться</button>
            <a href="" class="text-center hover:text-orange-600">Вернуться на главную</a>
        </form>
    </div>
</section>
</x-layout>