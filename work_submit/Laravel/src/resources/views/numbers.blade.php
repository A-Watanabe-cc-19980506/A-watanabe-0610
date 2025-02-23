<!DOCTYPE html>
<html>

<head>
    <title>Numbers</title>
    <style>
        .highlight {
            color: red;
            /* 任意の色 */
        }
    </style>
</head>

<body>
    <h1>Numbers from 1 to 10</h1>
    <ul>
        @for ($i = 1; $i <= 10; $i++)
            @if ($i==1 || $i==10)
            <li class="highlight">{{ $i }}</li> <!-- 最初と最後 -->
            @else
            <li>{{ $i }}</li>
            @endif
            @endfor
    </ul>
</body>

</html>