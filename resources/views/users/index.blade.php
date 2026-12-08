<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Список пользователей</title>

    <link rel="stylesheet" href="{{ mix('css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('css/turtle-navigation.css') }}">
</head>

<body>

@include('layouts.navigation')

<main class="container my-4">

    <a href="{{ route('turtles.index') }}"
       class="btn btn-secondary mb-4">
        Назад к списку черепах
    </a>

    <h1 class="mb-4">Список пользователей</h1>

    @if (session('success'))
        <p class="alert alert-success" role="status">{{ session('success') }}</p>
    @endif

    <div class="table-responsive">

        <table class="table table-bordered table-hover align-middle">

            <thead>
                <tr>
                    <th>ID</th>
                    <th>Имя пользователя</th>
                    <th>Роль</th>
                    <th>Черепахи</th>
                    <th>Дружба</th>
                </tr>
            </thead>

            <tbody>

                @forelse($users as $user)

                    <tr>
                        <td>{{ $user->id }}</td>

                        <td>{{ $user->name }}</td>

                        <td>
                            @if($user->is_admin)
                                Администратор
                            @else
                                Пользователь
                            @endif
                        </td>

                        <td>
                            <a href="{{ route('users.turtles', ['user' => $user->name]) }}"
                               class="btn btn-outline-primary">
                                Посмотреть черепах
                            </a>
                        </td>
                        <td>
                            @if ($user->is(auth()->user()))
                                Вы
                            @else
                                @php($isFriend = $friendIds->has($user->id))
                                @if ($isFriend)
                                    <span class="badge bg-success mb-1">В друзьях</span>
                                @endif
                                <form method="POST" action="{{ route($isFriend ? 'users.unfriend' : 'users.befriend', ['user' => $user->name]) }}">
                                    @csrf
                                    <button class="btn btn-outline-primary" type="submit">
                                        {{ $isFriend ? 'Удалить из друзей' : 'Добавить в друзья' }}
                                    </button>
                                </form>
                            @endif
                        </td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="5">
                            Пользователи отсутствуют.
                        </td>
                    </tr>

                @endforelse

            </tbody>

        </table>

    </div>

</main>

<script src="{{ mix('js/app.js') }}"></script>

</body>
</html>