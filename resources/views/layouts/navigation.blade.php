<header class="turtle-header">
    <nav aria-label="Основная навигация">
        <a class="turtle-brand" href="{{ route('turtles.index') }}">
            <img src="https://i.pinimg.com/1200x/05/41/6a/05416a22d07ebe44bc3df28d33651bdf.jpg" width="60" height="40" alt="">
            <span>Семейство черепах</span>
        </a>
        <div class="turtle-links">
            @guest
                <a href="{{ route('login') }}">Войти</a>
                <a href="{{ route('register') }}">Регистрация</a>
            @else
                <a href="{{ route('users.turtles', ['user' => auth()->user()->name]) }}">Мои черепахи</a>
                <a href="{{ route('users.feed', ['user' => auth()->user()->name]) }}">Моя лента</a>
                <a href="{{ route('users.index') }}">Пользователи</a>
                <a href="{{ route('turtles.create') }}">Загрузить</a>
                <details>
                    <summary>{{ auth()->user()->name }}</summary>
                    <div class="turtle-account">
                        <a href="{{ route('profile.edit') }}">Профиль</a>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit">Выйти</button>
                        </form>
                    </div>
                </details>
            @endguest
        </div>
    </nav>
</header>
