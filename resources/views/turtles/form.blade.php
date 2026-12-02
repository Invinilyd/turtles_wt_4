<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ isset($turtle) ? 'Редактирование черепахи' : 'Добавление черепахи' }}</title>

    <link rel="stylesheet" href="{{ mix('css/app.css') }}">
    <link rel="stylesheet" href="{{ asset('css/turtle-navigation.css') }}">
</head>
<body>

@include('layouts.navigation')

<div class="container mt-5">

    <a href="{{ route('turtles.index') }}" class="btn btn-secondary mb-4">
        Назад к списку
    </a>

    <h1 class="mb-4">
        {{ isset($turtle) ? 'Редактирование черепахи' : 'Добавление черепахи' }}
    </h1>

    <form
        action="{{ isset($turtle) ? route('turtles.update', $turtle) : route('turtles.store') }}"
        method="POST"
        enctype="multipart/form-data"
    >
        @csrf

        @if(isset($turtle))
            @method('PUT')
        @endif

        <div class="mb-3">
            <label for="name" class="form-label">Название черепахи</label>
            <input
                type="text"
                class="form-control"
                id="name"
                name="name"
                value="{{ old('name', $turtle->name ?? '') }}"
                maxlength="255"
                required
            >
            @error('name')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="latin_name" class="form-label">Латинское название</label>
            <input
                type="text"
                class="form-control"
                id="latin_name"
                name="latin_name"
                value="{{ old('latin_name', $turtle->latin_name ?? '') }}"
                maxlength="255"
                required
            >
            @error('latin_name')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="category" class="form-label">Категория</label>
            <input
                type="text"
                class="form-control"
                id="category"
                name="category"
                value="{{ old('category', $turtle->category ?? '') }}"
                maxlength="255"
                required
            >
            @error('category')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="short_description" class="form-label">Краткое описание</label>
            <textarea
                class="form-control"
                id="short_description"
                name="short_description"
                rows="3"
                required
            >{{ old('short_description', $turtle->short_description ?? '') }}</textarea>
            @error('short_description')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">Подробное описание</label>
            <textarea
                class="form-control"
                id="description"
                name="description"
                rows="5"
                required
            >{{ old('description', $turtle->description ?? '') }}</textarea>
            @error('description')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="image" class="form-label">Изображение черепахи</label>

            <input
                type="file"
                class="form-control"
                id="image"
                name="image"
                accept="image/jpeg,image/png,image/webp"
                {{ isset($turtle) ? '' : 'required' }}
            >

            @error('image')
                <div class="text-danger">{{ $message }}</div>
            @enderror

            @if(isset($turtle) && $turtle->image)
                <div class="mt-3">
                    <p>Текущее изображение:</p>
                    <img
                        src="{{ asset('storage/' . $turtle->image) }}"
                        alt="{{ $turtle->name }}"
                        class="img-thumbnail"
                        style="max-width: 200px;"
                    >
                </div>
            @endif
        </div>

        <div class="mb-3">
            <label for="discovery_date" class="form-label">Дата открытия</label>
            <input
                type="date"
                class="form-control"
                id="discovery_date"
                name="discovery_date"
                value="{{ old('discovery_date', isset($turtle) && $turtle->discovery_date ? $turtle->discovery_date->format('Y-m-d') : '') }}"
            >
            @error('discovery_date')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary">
            {{ isset($turtle) ? 'Сохранить изменения' : 'Добавить черепаху' }}
        </button>

    </form>

</div>

</body>
</html>
