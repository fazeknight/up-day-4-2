@extends('welcome')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-5">
        <div class="card shadow-sm">
            <div class="card-header bg-white fw-bold">Авторизация</div>
            <div class="card-body">
                <form action="{{ route('auth') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label">Логин</label>
                        <input type="text" name="login" class="form-control @error('login') is-invalid @enderror" required>
                        @error('login')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Пароль</label>
                        <input type="password" name="password" class="form-control @error('password') is-invalid @enderror" required>
                        @error('password')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <button class="btn btn-primary w-100 mb-3">Войти</button>
                    <div class="text-center">
                        <a href="{{ route('register') }}" class="btn btn-link">Еще не зарегистрированы? Регистрация</a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection