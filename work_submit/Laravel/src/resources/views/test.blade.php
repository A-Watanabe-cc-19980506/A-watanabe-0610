<html>
    <head>
        <title>MVCのテスト</title>
    </head>
    <body>
        @foreach($tests as $value)
        <p>カラム名1は{{ $value->カラム名1 }}です。</p>
        <p>カラム名2は{{ $value->カラム名2 }}です。</p>
        <p>カラム名3は{{ $value->カラム名3 }}です。</p>
        @endforeach
    </body>
</html>