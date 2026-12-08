<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Места обитания — {{ $turtle->name }}</title>
    <link rel="stylesheet" href="{{ mix('css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('css/turtle-navigation.css') }}">
</head>
<body>
@include('layouts.navigation')

<main class="container my-4">
    <h1 class="mb-4">Места обитания — {{ $turtle->name }}</h1>

    @if (session('success'))
        <p class="alert alert-success" role="status">{{ session('success') }}</p>
    @endif

    <div class="d-flex flex-wrap gap-2 mb-4">
        <a class="btn btn-secondary" href="{{ route('turtles.index') }}">В каталог черепах</a>
        @auth
            <a class="btn btn-primary" href="{{ route('habitats.create', $turtle) }}">Добавить место обитания</a>
        @endauth
    </div>

    @forelse ($habitats as $habitat)
        <article class="card mb-3">
            <div class="card-body text-break">
                <h2 class="h5">{{ $habitat->name }}</h2>
                <p>{{ $habitat->description }}</p>
                <p class="text-muted mb-0">
                    Автор: {{ $habitat->user->name }} ·
                    <time datetime="{{ $habitat->created_at->toAtomString() }}">{{ $habitat->created_at->format('d.m.Y H:i') }}</time>
                </p>
            </div>
        </article>
    @empty
        <p>Для этой черепахи пока нет мест обитания.</p>
    @endforelse
</main>
</body>
</html>
