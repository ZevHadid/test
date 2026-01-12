<!DOCTYPE html>
<html>
<head>
    <title>Laravel From Scratch</title>
    <style>
        body { font-family: sans-serif; }
        .container { width: 800px; margin: 0 auto; }
        .nav { padding: 10px 0; }
        .nav a { margin-right: 15px; }
        .card { border: 1px solid #ccc; padding: 20px; margin-top: 20px; }
    </style>
</head>
<body>
    <div class="container">
        <div class="nav">
            <a href="/">Home</a>
            @guest
                <a href="/login">Login</a>
                <a href="/register">Register</a>
            @else
                <a href="/logout">Logout</a>
            @endguest
        </div>
        @yield('content')
    </div>
</body>
</html>
