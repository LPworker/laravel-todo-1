<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Todoアプリ</title>
</head>
<body>

<h1>Todo一覧</h1>

<!-- 追加フォーム（C） -->
<form action="/todos" method="POST">
    @csrf
    <input type="text" name="title" placeholder="やること入力">
    <button type="submit">追加</button>
</form>

<hr>

<!-- 一覧（R） -->
@foreach($todos as $todo)
    <div>

        <!-- 更新フォーム（U） -->
        <form action="/todos/{{ $todo->id }}" method="POST" style="display:inline;">
            @csrf
            @method('PUT')
            <input type="text" name="title" value="{{ $todo->title }}">
            <button type="submit">更新</button>
        </form>

        <!-- 削除（D） -->
        <form action="/todos/{{ $todo->id }}" method="POST" style="display:inline;">
            @csrf
            @method('DELETE')
            <button type="submit">削除</button>
        </form>

    </div>
@endforeach

</body>
</html>
