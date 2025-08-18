<html>
  <head>
    <title>商品詳細</title>
    <link rel="stylesheet" href="{{ asset('/css/admin_product.css') }}">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
  </head>
  <body>
    <div id="container">
      <form method="post" action="{{ Route('admin.product.update',$products->id) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <label class="input_label" for="name">商品名</label>
        <input type="text" class="text_input_w100" name="name" id="name" value="{{ $products->name }}" required maxlength="255">
        @error('name')
      <div class="error_message">{{ $message }}</div>
    @enderror
        <br>
        <label class="input_label" for="price">値段</label>
        <input type="number" class="text_input_w100" name="price" id="price" value="{{ $products->price }}" required min="0" max="999999999">
        @error('price')
      <div class="error_message">{{ $message }}</div>
    @enderror
        <br>
        <p class="label">カテゴリ</p>
        @if ($products->category->category === 'ファッション')
        <span>{{ $products->category->category }}</span>
        @elseif($products->category->category === 'ホビー')
        <span>{{ $products->category->category }}</span>
        @elseif($products->category->category === '書籍')
        <span>{{ $products->category->category }}</span>
        @else
        <span>その他</span>
        @endif
        <input type="hidden" name="id" value="{{ $products->id }}">
        <br>
        <p class="label" style="margin-top:30px;">商品画像</p>
        <img src="{{ asset('storage/'.$products->image_path) }}" alt="画像" class="product_div">
        <br>
        <input class="submit_btn" type="submit" value="更新">
      </form>
      <div class="back_btn">
        <a href="{{ route('admin.product.index') }}">戻る</a>
      </div>
    </div>
  </body>
</html>