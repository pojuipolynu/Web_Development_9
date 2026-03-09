@extends('layouts.app')

@section('content')
        <h1>Products</h1>
        <ul>
                @foreach($products as $product)
                        <li>Name: {{$product->name}}<br>Category: {{$product->category->name}}<br>Creator: {{$product->user->name}}</li>
                        @if(auth()->id() === $product->user_id)
                                | <a href="{{ route('products.edit', $product->id) }}">Edit</a>
                        @endif
                @endforeach
                <div>
                        {{$products->links()}}
                </div>
        </ul>
@endsection