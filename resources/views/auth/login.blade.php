@extends('layouts.app')

@section('content')
    <h1>Login</h1>
    <form action="{{route('login')}}" method="POST">
        @csrf
        <input type="email" name="email" placeholder="Email" required><br>
        <input type="password" name="password" placeholder="Password" required><br>
        <button type="submit">Login</button>
    </form>
    <a href="{{route('register.form')}}">Register</a>
@endsection