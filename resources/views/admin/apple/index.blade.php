<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="utf-8">
    <title>Яблоки</title>
    <link href="//cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>

    </style>
</head>
<body class="container mt-4">
<h1 class="float-start">Управление яблоками</h1>

@if ($errors->any())
<div class="alert alert-danger">{{ $errors->first('error') }}</div>
@endif

<form method="POST" action="{{ route('admin.apple.generate') }}" class="mb-4 float-end">
    @csrf
    <label>Количество:
        <input type="number" name="count" min="1" max="20" value="5" style="width:80px;">
    </label>
    <button type="submit" class="btn btn-primary">Сгенерировать</button>
</form>

<table class="table table-bordered">
    <thead><tr>
        <th>Цвет</th>
        <th>Состояние</th>
        <th>Съедено, %</th>
        <th>Действия</th>
    </tr></thead>
    <tbody>
    @foreach($apples as $apple)
    @php
    switch ($apple->status) {
    case \App\Models\Apple::STATUS_ON_TREE: $status = 'Висит на дереве'; break;
    case \App\Models\Apple::STATUS_ON_GROUND: $status = 'Упало'; break;
    case \App\Models\Apple::STATUS_ROTTEN: $status = 'Гнилое'; break;
    default: $status = '—';
    }
    @endphp
    <tr>
        <td>
            @if(request()->has('color'))

            {{ $apple->color }} <small><a href="{{ route('admin.apple.index') }}">&times;</a></small>
            @else

            <a href="{{ route('admin.apple.index', ['color' => $apple->color]) }}" title="выбрать яблоки с цветом {{ $apple->color }}">{{ $apple->color }}</a>
            @endif
        </td>
        <td>{{ $status }}</td>
        <td>{{ number_format($apple->eaten_percent, 2) }}</td>
        <td>
            @if ($apple->status === \App\Models\Apple::STATUS_ON_TREE)
            <form method="POST" action="{{ route('admin.apple.fall', $apple->id) }}" style="display:inline;">
                @csrf
                <button type="submit" class="btn btn-warning btn-sm">Уронить</button>
            </form>
            @endif
            @if ($apple->status === \App\Models\Apple::STATUS_ON_GROUND)
            <form method="POST" action="{{ route('admin.apple.eat', $apple->id) }}" style="display:inline;">
                @csrf
                <input type="number" name="percent" min="1" max="{{ 100 - $apple->eaten_percent }}" value="10" style="width:60px;">
                <button type="submit" class="btn btn-success btn-sm">Съесть</button>
            </form>
            @endif
        </td>
    </tr>
    @endforeach
    </tbody>
</table>

<script src="//code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="//cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
