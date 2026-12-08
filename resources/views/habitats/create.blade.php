<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Добавление места обитания — {{ $turtle->name }}</title>
    <link rel="stylesheet" href="{{ mix('css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('css/turtle-navigation.css') }}">
</head>
<body>
@include('layouts.navigation')

<main class="container my-4">
    <h1 class="mb-4">Добавление места обитания — {{ $turtle->name }}</h1>

    <form method="POST" action="{{ route('habitats.store', $turtle) }}">
        @csrf
        <div class="mb-3">
            <label for="name" class="form-label">Название места обитания</label>
            <input id="name" name="name" type="text" class="form-control" value="{{ old('name') }}" maxlength="255" required>
            @error('name')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>
        <div class="mb-3">
            <label for="description" class="form-label">Описание</label>
            <textarea id="description" name="description" class="form-control" rows="4" required>{{ old('description') }}</textarea>
            @error('description')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>
        <button type="submit" class="btn btn-primary">Добавить</button>
        <a class="btn btn-secondary" href="{{ route('habitats.index', $turtle) }}">Отмена</a>
    </form>
</main>
</body>
</html>
