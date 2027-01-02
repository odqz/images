<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title></title>
    <link rel="stylesheet" href="{{asset('css/styles.css')}}">
    <script src="{{asset('js/modal.js')}}"></script>
</head>
<body>
    <nav>
        @if(Auth::check())
            <div>
                <a href="{{route('dashboard')}}">Dashboard</a>
                <a href="{{route('items.path', ['path' => 'user_' . Auth::user()->id])}}">My Items</a>
            </div>
        @endif

        <div>
            @if(Auth::check())
                <form action="{{route('logout')}}" method="post">
                    @csrf
                    @method('DELETE')
                    <button type="submit">Logout</button>
                </form>
            @else
                <a href="{{route('register')}}">Register</a>
                <a href="{{route('login')}}">Login</a>
            @endif
        </div>
    </nav>

    <main>
        {{ $slot }}
    </main>
</body>
</html>