<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Add Car</title>
</head>
<body>

@extends('layout')

@section('title', 'Add Car')

@section('content')

<h2>Add Car</h2>

<form action="{{ route('cars.store') }}" method="POST" class="mt-3">
    @csrf

    <div class="mb-3">
        <label class="form-label">Brand</label>
        <input type="text" name="brand" class="form-control">
    </div>

    <div class="mb-3">
        <label class="form-label">Model</label>
        <input type="text" name="model" class="form-control">
    </div>

    <div class="mb-3">
        <label class="form-label">Year</label>
        <input type="number" name="year" class="form-control">
    </div>

    <div class="mb-3">
        <label class="form-label">Price</label>
        <input type="number" name="price" class="form-control">
    </div>

    <button class="btn btn-success">Save</button>
    <a href="{{ route('cars.index') }}" class="btn btn-secondary">Back</a>
</form>

@endsection


</body>
</html>
