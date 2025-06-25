<!DOCTYPE html>
<html lang="ja">
<head>
    <meta charset="UTF-8">
    <title>Blade ループ例</title>
    <style>
        .highlight-first { color: red; }
        .highlight-last { color: blue; }
    </style>
</head>
<body>
    <ul>
        @for ($i = 1; $i <= 10; $i++)
            @if ($i == 1)
                <li class="highlight-first">{{ $i }}</li>
            @elseif ($i == 10)
                <li class="highlight-last">{{ $i }}</li>
            @else
                <li>{{ $i }}</li>
            @endif
        @endfor
    </ul>
</body>
</html>