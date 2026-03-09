@extends('layouts.app')

@section('content')
    <h1>Add category</h1>
    <form action="{{route('categories.store')}}" method="POST">
        @csrf
        <input type="text" name="name" placeholder="Name" required>
        <button type="submit">Save</button>
    </form>
@endsection