@extends('layouts.app')

@section('content')
    <h1>Edit Product: {{ $product->name }}</h1>

    <form action="{{ route('products.update', $product->id) }}" method="POST">
        @csrf
        @method('PUT')
        <label for="name">Product Name:</label>
        <input type="text" name="name" value="{{ $product->name }}" required>
        <input type="hidden" name="category_id" value="{{ $product->category_id }}">
        <button type="submit">Update</button>
    </form>
@endsection