<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>ループ表示</title>
    <style>
        .first {color: red; font-weight： bold;}
        .last {color: blue; font-weight： bold;}
    </style>
</head>
<body>
    <h1>1~10のループ</h1>
    <ul>
        @for ($i = 1; $i <= 10; $i++)
        <li class="{{ $i === 1 ? 'first' : ($i === 10 ? 'last' : '') }}">
            {{ $i }}
        </li>
        @endfor
    </ul>
</body>
</html>