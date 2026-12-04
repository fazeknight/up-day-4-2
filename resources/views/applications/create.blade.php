@extends('welcome')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow-sm">
            <div class="card-header bg-white fw-bold">Оформление заявки на помещение</div>
            <div class="card-body">
                <form action="{{ route('applications.store') }}" method="POST">
                    @csrf

                    <div class="mb-3">
                        <label class="form-label">Выберите помещение</label>
                        <select name="room_id" class="form-select @error('room_id') is-invalid @enderror" required>
                            <option value="" disabled selected>-- Выберите из списка --</option>
                            @foreach($rooms as $room)
                                <option value="{{ $room->id }}">
                                    {{ $room->title }} ({{ $room->type }})
                                </option>
                            @endforeach
                        </select>
                        @error('room_id')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Предпочтительная дата начала конференции</label>
                        <input type="date" name="start_date" class="form-control @error('start_date') is-invalid @enderror" min="{{ date('Y-m-d') }}" value="{{ old('start_date') }}" required>
                        @error('start_date')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Способ оплаты</label>
                        <select name="payment_method" class="form-select @error('payment_method') is-invalid @enderror" required>
                            <option value="Банковская карта">Банковская карта</option>
                            <option value="Наличные">Наличные</option>
                            <option value="Безналичный расчет">Безналичный расчет</option>
                        </select>
                        @error('payment_method')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <button class="btn btn-primary w-100">Отправить заявку</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection