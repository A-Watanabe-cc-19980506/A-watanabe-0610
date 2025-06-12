<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>No Name</title>
</head>

<body>
    <p>userTop login</p>
    <form action="{{ route('logoutExec')}}" method="POST">
        @csrf
        <button>logout</button>
    </form>

</body>

</html>