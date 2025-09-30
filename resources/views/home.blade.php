<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
</head>
<body>
    <h2>Dashboard</h2>

    <p>Selamat datang, {{ Auth::user()->name }}!</p>
    <a href="{{ route('articles.index') }}">Artikel</a>

    {{-- <p>Total user terdaftar: <b>{{ $widget['user'] }}</b></p> --}}

    <nav>
        {{-- <a href="{{ route('profile') }}">Profile</a> | --}}
        <form method="POST" action="{{ route('logout') }}" style="display:inline;">
            @csrf
            <button type="submit">Logout</button>
        </form>
    </nav>
</body>
</html>
