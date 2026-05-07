<html>
  <head>
    <title>商品詳細</title>
    <link rel="stylesheet" href="{{ asset('/css/admin_product.css') }}">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
  </head>
  <body>
    <div id="container">
      <form method="post" action="/admin/products/{{ $product->id }}">
        @csrf
        @method('PATCH')
        <label class="input_label" for="name">商品名</label>
        <br>
        <input class="text_input_w100" type="text" name="name" required autocomplete="none" value="{{ $product->name }}" maxlength="255" >
        @if( $errors -> has('name') ) <div class="error">{{$errors->first('name')}}</div>  @endif
        <br>
        <label class="input_label" for="price">価格</label>
        <br>
        <input class="text_input_w100" type="number" name="price" required autocomplete="none" value="{{ $product->price }}" max="999999999" min="0" >
        @if( $errors -> has('price') ) <div class="error">{{$errors->first('price')}}</div>  @endif
        <br>
        <label class="input_label" for="category_id">カテゴリ</label>
        <br>
        <p>{{$product->category_id}}</p>
        <label class="input_label" for="image_path">商品画像</label>
        <br>
        <img class="edit_img" src="{{ $product->image_path }}" >
        <br>
        <input class="submit_btn" type="submit" value="更新">
      </form>
      <div class="back_btn">
        <a href="/admin/products">戻る</a>
      </div>  
    </body>
</html>