<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>

    <li>{{ $products->name }}</li>
    <li>{{ $products->id }}</li>
    @auth


    @if($existingFavorite)
    <form action="{{ route('favorite.destroy', ['id' => $products->id]) }}" method="POST">
        @csrf
        @method('DELETE') <!-- DELETE メソッドを指定 -->
        <input type="hidden" name="user_id" value="{{ Auth::user()->id }}" required>
        <input type="hidden" name="product_id" value="{{ $products->id }}" required>

        <button type="submit" class="btn btn-danger">お気に入り登録を解除</button>
    </form>
    @else

    <form action="{{ route('favorite.store', ['id' => $products->id]) }}" method="POST">
        @csrf
        <input type="hidden" name="user_id" value="{{ Auth::user()->id }}" required>
        <input type="hidden" name="product_id" value="{{ $products->id }}" required>
        <!-- まだお気に入り登録されていない場合 -->
        <button type="submit" class="btn btn-primary">お気に入り登録をする</button>
        @endif
    </form>
    @endauth


</body>

</html>