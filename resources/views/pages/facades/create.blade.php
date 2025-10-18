@extends('layouts.app')

@section('content')
    <h1>Добавить фасад</h1>

    <form action="{{ route('facades.store') }}" method="POST">
        @csrf
        <div>
            <label>Название:</label>
            <input type="text" name="name" required>
        </div>
        <div>
            <label>Материал:</label>
            <input type="text" name="material" required>
        </div>
        <div>
            <label>Каталог цвета:</label>
            <input type="text" name="color_catalog" required>
        </div>
        <div>
            <label>Номер цвета:</label>
            <input type="text" name="color_number" required>
        </div>
        <div>
            <label>Тип покрытия:</label>
            <input type="text" name="coating_type" required>
        </div>
        <div>
            <label>Цена:</label>
            <input type="number" step="0.01" name="price" required>
        </div>
        <button type="submit">Сохранить</button>
    </form>
@endsection
