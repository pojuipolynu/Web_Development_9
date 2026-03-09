<!DOCTYPE html>
<html lang="uk">

<head>
    <meta charset="UTF-8">
    <title>Main</title>
</head>

<body>
    <nav>
        <a href="/">Main</a> |
        @auth
            <a href="{{route('categories.full')}}">All categories</a> |
            <a href="{{route('products.full')}}">All products</a> |
            <a href="{{route('categories.create')}}">Add category</a> |
            <a href="{{route('products.create')}}">Add products</a> |
            <form action="{{route('logout')}}" method="POST">
                @csrf
                <button type="submit">LogOut</button>
            </form>
        @endauth

        @guest
            <a href="{{route('login.form')}}">Login</a> |
            <a href="{{route('register.form')}}">Register</a>
        @endguest
    </nav>

    <hr>
    <div>
        @yield('content')
    </div>
</body>

</html>