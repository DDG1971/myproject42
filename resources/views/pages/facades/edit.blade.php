@extends('layouts.app')

@section('title', 'Редактировать фасад')

@section('content')
    <h1>Редактировать фасад</h1>

    <form action="{{ route('facades.update', $facade->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Название:</label>
            <input type="text" name="name" value="{{ $facade->name }}" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Материал:</label>
            <input type="text" name="material" value="{{ $facade->material }}" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Каталог цвета:</label>
            <input type="text" name="color_catalog" value="{{ $facade->color_catalog }}" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Номер цвета:</label>
            <input type="text" name="color_number" value="{{ $facade->color_number }}" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Тип покрытия:</label>
            <input type="text" name="coating_type" value="{{ $facade->coating_type }}" class="form-control" required>
        </div>
        <div class="mb-3">
            <label>Цена:</label>
            <input type="number" step="0.01" name="price" value="{{ $facade->price }}" class="form-control" required>
        </div>

        <button type="submit" class="btn btn-success">Сохранить изменения</button>
    </form>
@endsection
