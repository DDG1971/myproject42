@extends('layouts.app')

@section('title', 'Список фасадов')

@section('content')
    <h1 class="mb-4">Список фасадов</h1>

    <a href="{{ route('facades.create') }}" class="btn btn-primary mb-3">Добавить фасад</a>

    <table class="table table-bordered">
        <thead>
        <tr>
            <th>Название</th>
            <th>Материал</th>
            <th>Каталог цвета</th>
            <th>Код цвета</th>
            <th>Покрытие</th>
            <th>Цена</th>
            <th>Действия</th>
        </tr>
        </thead>
        <tbody>
        @foreach($facades as $facade)
            <tr>
                <td>{{ $facade->name }}</td>
                <td>{{ $facade->material }}</td>
                <td>{{ $facade->color_catalog }}</td>
                <td>{{ $facade->color_number }}</td>
                <td>{{ $facade->coating_type }}</td>
                <td>{{ $facade->price }}</td>
                <td>
                    <a href="{{ route('facades.edit', $facade->id) }}" class="btn btn-sm btn-warning">Редактировать</a>
                    <form action="{{ route('facades.destroy', $facade->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Удалить фасад?')">
                            Удалить
                        </button>
                    </form>
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
@endsection
