<html>
  <head>
    <title>商品追加</title>
    <link rel="stylesheet" href="{{ asset('/css/admin_product.css') }}">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
  </head>
  <body>
    <div id="container">
      <form method="post" action="{{ route('admin.products.store')}}" enctype="multipart/form-data">
        @csrf
        <label class="input_label" for="category_id">カテゴリ</label>
        <br>
        <select class="text_input_w100" name="category_id" id="category_id" value = "{{ old('category_id') }}" required>
          <?php
            use  App\Models\Category;
            $category = Category::all()->pluck('category')->toArray();
            for( $i = 0 ; $i < Category::count('category') ; $i++){?>
              <option><?php echo $category[$i] ?></option>
          <?}?>
        </select>
        <div class="error_msg" style="color:red;">
          <?php
              if(!empty($error_msg)){
                  echo $error_msg;
              }
          ?>
        </div>
        <br>
        <label class="input_label" for="name">商品名</label>
        <br>
        <input class="text_input_w100" type="text" name="name" id="name" value = "{{ old('name') }}" required maxlength="255">
        <div style="color:red;">
          <div class="error_msg"><?php echo $errors->first('name') ?></div>
        </div>
        <br>
        <label class="input_label" for="price">価格</label>
        <br>
        <input class="text_input_w100" type="number" name="price" id="price" value = "{{ old('price') }}" required min="0" max="999999999">
        <div style="color:red;">
          <div class="error_msg"><?php echo $errors->first('price') ?></div>
        </div>
        <br>
        <label class="input_label" for="image_path">商品画像</label>
        <br>
        <input type="file" name="image_path" id="image_path" value = "{{ old('image_path') }}" class="form-control" required>
        <div style="color:red;">
          <div class="error_msg"><?php echo $errors->first('image_path') ?></div>
        </div>
        <br>
        <input class="submit_btn" type="submit" value="登録">
      </form>
      <div class="back_btn">
        <a href="{{ route('admin.index')}}">戻る</a>
      </div>  
    </div>
  </body>
</html>