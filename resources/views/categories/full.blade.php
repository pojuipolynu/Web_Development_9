@extends('layouts.app')

@section('content')
    <h1>Categories</h1>
    <ul>
        @foreach($categories as $category)
            <li>
                <a href="{{route('categories.products', $category->id)}}">
                    {{$category->name}}
                </a>
                Creator: {{$category->user->name}}

                @if(auth()->id() === $category->user_id)
                    | <a href="{{route('categories.edit', $category->id)}}">Edit</a>
                @endif
            </li>
        @endforeach
    </ul>
    
    <div>
        {{ $categories->links() }}
    </div>
@endsection