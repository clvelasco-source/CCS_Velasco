<!DOCTYPE html>
<html>
<head>
    <title>CCS Website</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <header>
        <h1>College of Computer Studies</h1>
        <nav>
            <a href="{{ url('/') }}">Home</a> |
            <a href="{{ url('/about') }}">About</a> |
            <a href="{{ url('/contact') }}">Contact</a>
        </nav>
        <hr>
    </header>

    <main>
        @yield('content')
    </main>

    <footer>
        <hr>
        <p>&copy; 2025 CCS Department</p>
    </footer>
</body>
</html>