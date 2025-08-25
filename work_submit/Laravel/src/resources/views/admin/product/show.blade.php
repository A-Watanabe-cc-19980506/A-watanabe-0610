
<html>
  <head>
    <title>商品詳細</title>
    <link rel="stylesheet" href="{{ asset('/css/admin_product.css') }}">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
  </head>
  <body>
    <div id="container">
        <form method="post" action="{{ route('admin.product.update') }}">
            @csrf
            @method('PUT')
            <input type="hidden" name="id" value="{{ $product->id }}">
            <label class="input_label" for="title">商品名</label>
            <input type="text" class="text_input_w100" name="name" value="{{ $product->name }}" required maxlength="255">
            <br>
            <label class="input_label" for="text">値段</label>
            <br>
            <input type="number" class="text_input_w100" name="price" value="{{ $product->price }}" id="price" required min="0" max="999999999">
            <br>
            <label class="input_label">カテゴリ</label>
            <br>
            <span>{{ $product->category }}</span>
            <br>
            <p class="input_label" style="margin-top:30px;">商品画像</p>
            <img src="{{ $product->image_path }}" alt="{{ $product->name }}" style="width: 50%;">
            <br>
            <input class="submit_btn" type="submit" value="更新">
        </form>
        <div class="back_btn">
            <a href="{{ route('admin.product.index') }}">戻る</a>
        </div>  
    </div>
  </body>
</html>