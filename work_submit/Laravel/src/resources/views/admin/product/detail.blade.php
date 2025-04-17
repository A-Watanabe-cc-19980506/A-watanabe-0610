<html>
    <head>
        <title>商品詳細</title>
        <link rel="stylesheet" href="{{ asset('/css/admin_product.css') }}">
    </head>
    <body>
        <div id="container">
        <form method="post" action="{{route('admin.product.update',['id' => $product->id])}}" enctype="multipart/form-data">
            @csrf 
            <label class="input_label" for="name">商品名</label>
            <br>
            <input class="text_input_w100" type="text" name="name" value="{{$product['name']}}" required maxlength="255">
            @error('name')
            <div class="error-msg">{{$message}}</div>
            @enderror
            <br>
            <label class="input_label" for="price">価格</label>
            <br>
            <input class="text_input_w100" type="number" name="price" value="{{$product['price']}}" required minlength="0" maxlength="999999999">
            @error('price')
            <div class="error-msg">{{$message}}</div>
            @enderror
            <br>
            <label class="input_label" for="category_id">カテゴリ</label>
            <br>
            <p>{{ $product['category']?? '未設定' }}</p>
            @error('category_id')
            <div class="error-msg">{{$message}}</div>
            @enderror
            <br>
            
            <label class="input_label" for="image_path">商品画像</label>
            <br>
            <img src="{{ asset('storage/' . $product['image_path'])}}" alt="{{$product['name']}}" class="img">
            @error('image_path')
            <div class="error-msg">{{$message}}</div>
            @enderror
            <br>
            <input class="submit_btn" type="submit" value="更新">
        </form>
        <div class="back_btn">
            <a href="{{route('admin.product.list')}}">戻る</a>
        </div>  
        </div>
  
        </form>
    </body>
</html>