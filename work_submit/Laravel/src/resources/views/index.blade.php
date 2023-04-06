<html>
    <head>
        <title>test</title>
    </head>
    <body>
        <form method="post" action="{{ route('sample_to') }}">
            @csrf
            <input type="submit"></input>
        </form>
        {{ $var }}
    </body>
</html>