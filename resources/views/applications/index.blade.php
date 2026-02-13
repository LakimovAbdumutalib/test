<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Заявки</title>
</head>
<body>
    <h1>Список заявок</h1>
    <form method="GET" action="/applications" style="margin-bottom: 15px;">
    <select name="status">
        <option value="">Все статусы</option>
        <option value="draft" @selected(request('status')==='draft')>Draft</option>
        <option value="submitted" @selected(request('status')==='submitted')>Submitted</option>
    </select>

    <select name="product_type">
        <option value="">Все продукты</option>
        <option value="card" @selected(request('product_type')==='card')>Карта</option>
        <option value="deposit" @selected(request('product_type')==='deposit')>Депозит</option>
        <option value="credit" @selected(request('product_type')==='credit')>Кредит</option>
    </select>

    <input type="text" name="inn" placeholder="ИНН" value="{{ request('inn') }}">

    <button type="submit">Фильтр</button>
    <a href="/applications">Сброс</a>
</form>


    @if($errors->any())
    <div style="color:red;">
        <ul>
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif


    <p><a href="/applications/create">Создать заявку</a></p>

    @if($applications->count() === 0)
        <p>Пока заявок нет.</p>
    @else
        <table border="1" cellpadding="8" cellspacing="0">
            <thead>
            <tr>
                <th>ФИО</th>
                <th>ИНН</th>
                <th>Тип продукта</th>
                <th>Статус</th>
                <th>Дата создания</th>
                <th>Действия</th>
            </tr>
            </thead>
            <tbody>
            @foreach($applications as $app)
                <tr>
                    <td>{{ $app->customer_full_name }}</td>
                    <td>{{ $app->inn }}</td>
                    <td>{{ $app->product_type }}</td>
                    <td>{{ $app->status }}</td>
                    <td>{{ $app->created_at }}</td>
                    <td>
                        @if($app->status === 'draft')
                            <a href="/applications/{{ $app->id }}/edit">Редактировать</a>

                            <form method="POST" action="/applications/{{ $app->id }}/submit" style="display:inline;">
                                @csrf
                                <button type="submit">Подать заявку</button>
                            </form>
                        @else
                            —
                        @endif
                    </td>

                </tr>
            @endforeach
            </tbody>
        </table>

        <div style="margin-top: 12px;">
            {{ $applications->links() }}
        </div>
    @endif
</body>
</html>
