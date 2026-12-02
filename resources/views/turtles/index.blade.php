<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Семейство черепах</title>

    <link rel="stylesheet" href="{{ mix('css/app.css') }}">
</head>

<body>


<header>
    <nav class="navbar border-bottom">
        <div class="container">

            <a class="navbar-brand d-flex align-items-center"
               href="{{ route('turtles.index') }}">

                <img
                    src="https://i.pinimg.com/1200x/05/41/6a/05416a22d07ebe44bc3df28d33651bdf.jpg"
                    alt="Логотип"
                    width="60"
                    height="40"
                    class="navbar-logo me-2 rounded"
                >

                Семейство черепах
            </a>

            <div class="d-flex gap-2">

                @auth
                    <a href="{{ route('users.index') }}"
                    class="btn btn-outline-primary">
                        Пользователи
                    </a>

                    <a href="{{ route('turtles.create') }}"
                    class="btn btn-primary">
                        Загрузить
                    </a>
                @endauth

            </div>

        </div>
    </nav>
</header>



<main class="container my-4">

    <h1 class="mb-4">Представители семейства</h1>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    <!-- сетка -->
    <div class="row row-cols-1 row-cols-sm-2 row-cols-md-2 row-cols-lg-3 row-cols-xl-4 row-cols-xxl-4 row-cols-xxxl-5 g-4 justify-content-center">

        @forelse($turtles as $turtle)

            <div class="col">

                <div class="card h-100 {{ $turtle->trashed() ? 'opacity-50' : '' }}">

                    <!-- фото и категория -->
                    <div class="position-relative">

                        @if($turtle->image)

                            <img
                                src="{{ asset('storage/' . $turtle->image) }}"
                                class="card-img-top img-fluid"
                                alt="{{ $turtle->name }}"
                            >

                        @endif

                        <span class="badge position-absolute top-0 start-0 m-2">
                            {{ $turtle->category }}
                        </span>
                        @if($turtle->trashed())
                            <span class="badge bg-danger text-white position-absolute top-0 end-0 m-2">
                                Удалена
                            </span>
                        @endif

                    </div>


                    <!-- содержимое карточки -->
                    <div class="card-body d-flex flex-column">

                        <h5 class="card-title">
                            {{ $turtle->name }}
                        </h5>

                        <p class="text-muted small mb-2">
                            Владелец: {{ $turtle->user?->name ?? 'Не указан' }}
                        </p>

                        <p class="card-text">
                            {{ $turtle->short_description }}
                        </p>


                        <!-- кнопки -->
                        <div class="mt-auto d-flex flex-column gap-2">
                            @if(!$turtle->trashed())
                                <button
                                    type="button"
                                    class="btn btn-outline-primary"
                                    data-bs-toggle="modal"
                                    data-bs-target="#turtleModal"
                                    data-url="{{ route('turtles.show', $turtle) }}"
                                >
                                    Подробнее
                                </button>

                                @can('modify-object', $turtle)
                                    <!-- редактировать -->
                                    <a
                                        href="{{ route('turtles.edit', $turtle) }}"
                                        class="btn btn-outline-primary"
                                    >
                                        Редактировать
                                    </a>

                                    <!-- удалить -->
                                    <form
                                        action="{{ route('turtles.destroy', $turtle) }}"
                                        method="POST"
                                        onsubmit="return confirm('Вы действительно хотите удалить эту черепаху?')"
                                    >

                                        @csrf
                                        @method('DELETE')

                                        <button
                                            type="submit"
                                            class="btn btn-outline-primary w-100"
                                        >
                                            Удалить
                                        </button>

                                    </form>
                                @endcan
                            @else
                                @can('admin-only')
                                    <!-- Восстановление -->
                                    <form
                                        action="{{ route('turtles.restore', $turtle->id) }}"
                                        method="POST"
                                    >
                                        @csrf

                                        <button
                                            type="submit"
                                            class="btn btn-success w-100"
                                        >
                                            Восстановить
                                        </button>
                                    </form>

                                    <!-- Окончательное удаление -->
                                    <form
                                        action="{{ route('turtles.purge', $turtle->id) }}"
                                        method="POST"
                                        onsubmit="return confirm('Удалить черепаху навсегда? Восстановление будет невозможно.')"
                                    >
                                        @csrf

                                        <button
                                            type="submit"
                                            class="btn btn-danger w-100"
                                        >
                                            Удалить навсегда
                                        </button>
                                    </form>

                                @endcan
                            @endif

                        </div>

                    </div>

                </div>

            </div>

        @empty

            <div class="col-12">
                <p>Пока черепах нет.</p>
            </div>

        @endforelse

    </div>

</main>


<!-- подвал  -->
<footer class="container border-top py-3 mt-4 d-flex justify-content-between align-items-center">

    <span>Петрова Рената</span>

    <div class="d-flex gap-2">

        <a
            href="https://vk.ru/poop3240"
            class="social-link"
            target="_blank"
            rel="noopener noreferrer"
            aria-label="ВКонтакте"
        >
            <i class="fa-brands fa-vk"></i>
        </a>

        <a
            href="https://t.me/+pg7V9dgC92tmODhi"
            class="social-link"
            target="_blank"
            rel="noopener noreferrer"
            aria-label="Telegram"
        >
            <i class="fa-brands fa-telegram"></i>
        </a>

        <a
            href="https://github.com/Invinilyd"
            class="social-link"
            target="_blank"
            rel="noopener noreferrer"
            aria-label="GitHub"
        >
            <i class="fa-brands fa-github"></i>
        </a>

    </div>

</footer>


<!-- модалки  -->
<div
    class="modal fade"
    id="turtleModal"
    tabindex="-1"
    aria-labelledby="turtleModalLabel"
    aria-hidden="true"
>

    <div class="modal-dialog modal-dialog-centered modal-lg">

        <div class="modal-content">

            <div class="modal-header">

                <h5 class="modal-title" id="turtleModalLabel">
                    Подробная информация
                </h5>

                <button
                    type="button"
                    class="btn-close"
                    data-bs-dismiss="modal"
                    aria-label="Закрыть"
                ></button>

            </div>

            <div class="modal-body" id="turtleModalBody">
                Загрузка...
            </div>

            <div class="modal-footer">

                <button
                    type="button"
                    class="btn btn-secondary"
                    data-bs-dismiss="modal"
                >
                    Закрыть
                </button>

            </div>

        </div>

    </div>

</div>


<script src="{{ mix('js/app.js') }}"></script>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const modal = document.getElementById('turtleModal');
    const modalBody = document.getElementById('turtleModalBody');

    modal.addEventListener('show.bs.modal', async function (event) {

        const button = event.relatedTarget;
        const url = button.getAttribute('data-url');

        modalBody.textContent = 'Загрузка...';

        try {

            const response = await fetch(url, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            });

            if (!response.ok) {
                throw new Error('Ошибка загрузки');
            }

            modalBody.innerHTML = await response.text();

        } catch (error) {

            modalBody.textContent =
                'Не удалось загрузить информацию.';

        }

    });

});
</script>

</body>
</html>
