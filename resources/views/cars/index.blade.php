<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Cars</title>
</head>
<body>

@extends('layout')

@section('title', 'Cars list')

@section('content')

<div class="d-flex justify-content-between mb-3">
    <h2>Cars</h2>
    <a href="{{ route('cars.create') }}" class="btn btn-success">
        ➕ Add Car
    </a>
</div>

<table class="table table-bordered table-striped">
    <thead class="table-dark">
        <tr>
            <th>Brand</th>
            <th>Model</th>
            <th>Year</th>
            <th>Price</th>
            <th width="180">Actions</th>
        </tr>
    </thead>

    <tbody>
    @foreach($cars as $car)
        <tr>
            <td>{{ $car->brand }}</td>
            <td>{{ $car->model }}</td>
            <td>{{ $car->year }}</td>
            <td>{{ $car->price }} ₽</td>
            <td>
                <a href="{{ route('cars.edit', $car) }}" class="btn btn-primary btn-sm">
                    ✏ Edit
                </a>

                <form action="{{ route('cars.destroy', $car) }}"
                      method="POST"
                      class="d-inline">
                    @csrf
                    @method('DELETE')

                    <button class="btn btn-danger btn-sm"
                            onclick="return confirm('Delete car?')">
                        🗑 Delete
                    </button>
                </form>
            </td>
        </tr>
    @endforeach
    </tbody>
</table>

@endsection


</body>
</html>
