<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Портал «Конференции.РФ»</title>
    <link rel="stylesheet" href="{{ asset('assets/css/bootstrap.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/style.css') }}">
</head>
<body class="bg-light">

    <nav class="navbar navbar-expand-lg navbar-dark bg-primary mb-4">
        <div class="container">
            <a class="navbar-brand fw-bold" href="#">Конференции.РФ</a>
            <div class="ms-auto">
                @auth
                    <span class="text-white me-3">{{ auth()->user()->name }}</span>
                    @if(auth()->user()->is_admin)
                        <a href="{{ route('admin.index') }}" class="btn btn-warning btn-sm me-2">Админка</a>
                    @else
                        <a href="{{ route('dashboard') }}" class="btn btn-light btn-sm me-2">Мои заявки</a>
                        <a href="{{ route('applications.create') }}" class="btn btn-outline-light btn-sm me-2">Новая заявка</a>
                    @endif
                    <form action="{{ route('logout') }}" method="POST" class="d-inline">
                        @csrf
                        <button class="btn btn-danger btn-sm">Выход</button>
                    </form>
                @endauth
            </div>
        </div>
    </nav>

    <div class="container">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        @yield('content')
    </div>

</body>
</html>