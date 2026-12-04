@extends('welcome')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h2>История моих заявок</h2>
    <a href="{{ route('applications.create') }}" class="btn btn-success">Оформить новую заявку</a>
</div>

@if($applications->isEmpty())
    <div class="alert alert-info">У вас пока нет поданных заявок.</div>
@else
    <div class="row">
        @foreach($applications as $app)
            <div class="col-md-6 mb-3">
                <div class="card shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title">{{ $app->room->title }}</h5>
                        <p class="mb-1"><strong>Тип помещения:</strong> {{ $app->room->type }}</p>
                        <p class="mb-1"><strong>Дата начала:</strong> {{ \Carbon\Carbon::parse($app->start_date)->format('d.m.Y') }}</p>
                        <p class="mb-1"><strong>Способ оплаты:</strong> {{ $app->payment_method }}</p>
                        <p class="mb-2"><strong>Статус:</strong>
                            @php
                                $badgeClass = match($app->status) {
                                    'Новая' => 'secondary',
                                    'Мероприятие назначено' => 'info',
                                    'Мероприятие завершено' => 'success',
                                    default => 'secondary'
                                };
                            @endphp
                            <span class="badge bg-{{ $badgeClass }}">{{ $app->status }}</span>
                        </p>

                        <hr>
                        <h6>Отзыв о мероприятии:</h6>
                        @if($app->review)
                            <p class="text-muted mb-0"><em>"{{ $app->review }}"</em></p>
                        @else
                            <form action="{{ route('applications.review', $app->id) }}" method="POST">
                                @csrf
                                <div class="mb-2">
                                    <textarea name="review" class="form-control form-control-sm" placeholder="Оставьте отзыв..." required></textarea>
                                </div>
                                <button class="btn btn-sm btn-outline-primary">Сохранить отзыв</button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endif
@endsection