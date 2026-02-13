<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Создать заявку</title>
</head>
<body>
    <h1>Создать заявку</h1>

    <p><a href="/applications">← Назад к списку</a></p>

    <form method="POST" action="/applications">
        @csrf

        <div>
            <label>ФИО клиента</label><br>
            <input type="text" name="customer_full_name" value="{{ old('customer_full_name') }}">
            @error('customer_full_name')
                <div style="color:red;">{{ $message }}</div>
            @enderror
        </div>

        <div>
            <label>ИНН *</label><br>
            <input type="text" name="inn" value="{{ old('inn') }}">
            @error('inn')
                <div style="color:red;">{{ $message }}</div>
            @enderror
        </div>

        <div>
            <label>Тип продукта *</label><br>
            <select name="product_type">
                <option value="">— выбери —</option>
                <option value="card" @selected(old('product_type')==='card')>Карта</option>
                <option value="deposit" @selected(old('product_type')==='deposit')>Депозит</option>
                <option value="credit" @selected(old('product_type')==='credit')>Кредит</option>
            </select>
            @error('product_type')
                <div style="color:red;">{{ $message }}</div>
            @enderror
        </div>

        <div>
            <label>Сумма</label><br>
            <input type="number" step="0.01" name="amount" value="{{ old('amount') }}">
            @error('amount')
                <div style="color:red;">{{ $message }}</div>
            @enderror
        </div>

        <div>
            <label>Комментарий сотрудника</label><br>
            <textarea name="employee_comment">{{ old('employee_comment') }}</textarea>
            @error('employee_comment')
                <div style="color:red;">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit">Сохранить как черновик</button>
    </form>
</body>
</html>

