<!-- resources/views/layouts/app.blade.php -->
<!DOCTYPE html>
<html>
<head>
    <title>Contacts App</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
</head>
<body>
    <div class="container">
        <h1>Contacts CRUD</h1>
        @if(session('status'))
            <p style="color: green;">{{ session('status') }}</p>
        @endif

        {{-- This is where child views load --}}
        @yield('content')
    </div>
</body>
</html>