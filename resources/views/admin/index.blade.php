@extends('welcome')

@section('content')
<h2>Панель управления администратора</h2>

<div class="table-responsive shadow-sm bg-white rounded mt-3 p-3">
    <table class="table table-striped align-middle">
        <thead>
            <tr>
                <th>#</th>
                <th>ФИО пользователя</th>
                <th>Контакты</th>
                <th>Помещение</th>
                <th>Дата начала</th>
                <th>Оплата</th>
                <th>Статус</th>
                <th>Действия</th>
            </tr>
        </thead>
        <tbody>
            @foreach($applications as $app)
                <tr>
                    <td>{{ $app->id }}</td>
                    <td>{{ $app->user->name }}</td>
                    <td>{{ $app->user->phone }}<br><small class="text-muted">{{ $app->user->email }}</small></td>
                    <td>{{ $app->room->title }}<br><small class="text-muted">({{ $app->room->type }})</small></td>
                    <td>{{ \Carbon\Carbon::parse($app->start_date)->format('d.m.Y') }}</td>
                    <td>{{ $app->payment_method }}</td>
                    <td>
                        @php
                            $badgeClass = match($app->status) {
                                'Новая' => 'secondary',
                                'Мероприятие назначено' => 'info',
                                'Мероприятие завершено' => 'success',
                                default => 'secondary'
                            };
                        @endphp
                        <span class="badge bg-{{ $badgeClass }}">{{ $app->status }}</span>
                    </td>
                    <td>
                        <form action="{{ route('admin.status', $app->id) }}" method="POST" class="d-flex">
                            @csrf
                            @method('PATCH')
                            <select name="status" class="form-select form-select-sm me-2">
                                <option value="Новая" {{ $app->status === 'Новая' ? 'selected' : '' }}>Новая</option>
                                <option value="Мероприятие назначено" {{ $app->status === 'Мероприятие назначено' ? 'selected' : '' }}>Мероприятие назначено</option>
                                <option value="Мероприятие завершено" {{ $app->status === 'Мероприятие завершено' ? 'selected' : '' }}>Мероприятие завершено</option>
                            </select>
                            <button class="btn btn-sm btn-primary">Изменить</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection