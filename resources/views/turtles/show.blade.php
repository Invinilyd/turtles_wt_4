<div class="text-center mb-4">
    <h3>{{ $turtle->name }}</h3>

    @if($turtle->image)
        <img
            src="{{ asset('storage/' . $turtle->image) }}"
            alt="{{ $turtle->name }}"
            class="img-fluid rounded mt-3"
            style="max-width: 400px; max-height: 350px; object-fit: contain;"
        >
    @endif
</div>

<hr>

<p>
    <strong>Латинское название:</strong>
    {{ $turtle->latin_name }}
</p>

<p>
    <strong>Категория:</strong>
    {{ $turtle->category }}
</p>

<p>
    <strong>Краткое описание:</strong>
</p>

<p>{{ $turtle->short_description }}</p>

<p>
    <strong>Подробное описание:</strong>
</p>

<p>{{ $turtle->description }}</p>

<p>
    <strong>Дата открытия:</strong>
    {{ $turtle->discovery_date
        ? $turtle->discovery_date->format('d.m.Y')
        : 'Не указана' }}
</p>
