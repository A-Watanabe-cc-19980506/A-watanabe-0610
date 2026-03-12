<!doctype html>
<html lang="{{app()->getLocale()}}">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta http-equiv="X-UA-Compatible" content="ie=edge">

        <title>Code Strategy Work</title>

    </head>
    <body>
        <p>Code Strategy Work</p>
        @foreach (range(1, 10) as $number)
            @if ($loop->first)
                <p style="color: red;">{{ $number }}</p>
            @elseif ($loop->last)
                <p style="color: blue;">{{ $number }}</p>
            @else
                <p>{{ $number }}</p>
            @endif
        @endforeach
    </body>
</html>
<!-- これはBlandeのハンズオンです -->