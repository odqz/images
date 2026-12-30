<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Images</title>
    <link rel="stylesheet" href="{{ asset('styles.css') }}">
</head>
<body>
    <nav>
        <div>
            <a href="/">Home</a>
            <a href="">Add picture</a>
        </div>
        <div>
            @if(Auth::check())
                <a href="{{ route('logout') }}">Logout</a>
            @else
                <a href="{{ route('register') }}">Register</a>
                <a href="{{ route('login') }}">Login</a>
            @endif
        </div>
    </nav>

    <main>
        {{ $slot }}
    </main>
</body>
</html>