<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>商品詳細</title>
    <link rel="stylesheet" href="{{ asset('/css/admin_product.css') }}">
</head>

<body>
    <div id="container">
        <form method="post" action="{{route('admin.product.update',$detail->id)}}" enctype="multipart/form-data">
            @method('PUT')
            @csrf
            <label class="input_label" for="name">商品名</label>
            <input type="text" class="text_input_w100" name="name" id="name" value="{{$detail->name}}" required maxlength="255">
            <br>
            <label class="input_label" for="price">値段</label>
            <input type="number" class="text_input_w100" name="price" id="price" value="{{$detail->price}}" required min="0" max="999999999">
            <br>
            <p class="label">カテゴリ</p>
            <span>{{$category}}</span>
            <br>
            <p class="label" style="margin-top:30px;">商品画像</p>
            @if($detail->image_path)
            <img src="{{asset('storage/' . $detail->image_path) }}" alt="{{$detail->name}}" class="product_div">
            @endif
            <br>
            <input class="submit_btn" type="submit" value="更新">
        </form>
        <div class="back_btn" style="margin-top: 15px;">
            <a href="{{route('admin.product.top')}}">戻る</a>
        </div>
    </div>
</body>

</html>