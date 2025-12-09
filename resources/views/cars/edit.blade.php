<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Edit Car</title>
</head>
<body>

@extends('layout')

@section('title', 'Edit Car')

@section('content')

<h2>Edit Car</h2>

<form action="{{ route('cars.update', $car) }}" method="POST" class="mt-3">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label class="form-label">Brand</label>
        <input type="text" name="brand" class="form-control" value="{{ $car->brand }}">
    </div>

    <div class="mb-3">
        <label class="form-label">Model</label>
        <input type="text" name="model" class="form-control" value="{{ $car->model }}">
    </div>

    <div class="mb-3">
        <label class="form-label">Year</label>
        <input type="number" name="year" class="form-control" value="{{ $car->year }}">
    </div>

    <div class="mb-3">
        <label class="form-label">Price</label>
        <input type="number" name="price" class="form-control" value="{{ $car->price }}">
    </div>

    <button class="btn btn-primary">Update</button>
    <a href="{{ route('cars.index') }}" class="btn btn-secondary">Back</a>
</form>

@endsection


</body>
</html>
