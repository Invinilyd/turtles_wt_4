<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Список черепах</title>

    <link rel="stylesheet" href="{{ mix('css/app.css') }}">
</head>
<body>

<div class="container mt-5">

    <h1 class="mb-4">Список черепах</h1>

    <a href="{{ route('turtles.create') }}" class="btn btn-success mb-4">
        Добавить черепаху
    </a>

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    @forelse ($turtles as $turtle)

        <div class="card mb-3">
            <div class="card-body">

                <h5 class="card-title">{{ $turtle->name }}</h5>

                @if($turtle->image)
                    <img
                        src="{{ asset('storage/' . $turtle->image) }}"
                        alt="{{ $turtle->name }}"
                        class="img-fluid rounded mb-3"
                        style="max-width: 300px;"
                    >
                @endif

                <p class="card-text">
                    {{ $turtle->short_description }}
                </p>

                <button
                    type="button"
                    class="btn btn-primary"
                    data-bs-toggle="modal"
                    data-bs-target="#turtleModal"
                    data-url="{{ route('turtles.show', $turtle) }}"
                >
                    Подробнее
                </button>

                <a href="{{ route('turtles.edit', $turtle) }}"
                   class="btn btn-warning">
                    Редактировать
                </a>

                <form action="{{ route('turtles.destroy', $turtle) }}"
                      method="POST"
                      class="d-inline"
                      onsubmit="return confirm('Вы действительно хотите удалить эту черепаху?')">

                    @csrf
                    @method('DELETE')

                    <button type="submit" class="btn btn-danger">
                        Удалить
                    </button>
                </form>

            </div>
        </div>

    @empty
        <p>Пока черепах нет.</p>
    @endforelse

</div>

<!-- Модальное окно -->
<div class="modal fade" id="turtleModal" tabindex="-1"
     aria-labelledby="turtleModalLabel" aria-hidden="true">

    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header">
                <h5 class="modal-title" id="turtleModalLabel">
                    Подробная информация
                </h5>

                <button type="button" class="btn-close"
                        data-bs-dismiss="modal"
                        aria-label="Закрыть"></button>
            </div>

            <div class="modal-body" id="turtleModalBody">
                Загрузка...
            </div>

            <div class="modal-footer">
                <button type="button" class="btn btn-secondary"
                        data-bs-dismiss="modal">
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
            modalBody.textContent = 'Не удалось загрузить информацию.';
        }
    });
});
</script>

</body>
</html>
