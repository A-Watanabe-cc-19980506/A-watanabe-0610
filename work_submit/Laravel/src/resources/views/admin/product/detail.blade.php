<?php 
//dd($record_info);
?>
<html>
  <head>
    <title>商品詳細</title>
    <link rel="stylesheet" href="{{ asset('/css/product_detail.css') }}">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
  </head>
  <body>
    <div id="container">
      <form method="post" action="{{route('admin.product.update')}}" enctype="multipart/form-data">
      @csrf
        <input type="hidden" name="id" id="id" value="<?php echo $record_info['id']; ?>">
        <label class="input_label" for="name">商品名</label>
        <input type="text" class="text_input_w100" name="name" id="name" value="<?php echo $record_info['name']; ?>" required maxlength="255">
        <div style="color:red;">
            <div class="error_msg"><?php echo $errors->first('name') ?></div>
        </div>
        <br>
        <label class="input_label" for="price">値段</label>
        <input type="number" class="text_input_w100" name="price" id="price" value="<?php echo $record_info['price']; ?>" required min="0" max="999999999">
        <div style="color:red;">
            <div class="error_msg"><?php echo $errors->first('price') ?></div>
        </div>
        <br>
        <p class="label"></p>
        <span><?php echo $record_info['category_id']['0']; ?></span>
        <br>
        <p class="label" style="margin-top:30px;">商品画像</p>
        <img src="{{asset('storage/img/category/'.$record_info['image_path'])}}" alt="test" class="product_div">
        <div style="color:red;">
            <div class="error_msg"><?php echo $errors->first('image_path') ?></div>
        </div>
        <br>
        <input class="submit_btn" type="submit" value="更新">
      </form>
      <div class="back_btn">
        <a href="{{route('admin.product.list')}}">戻る</a>
      </div>
    </div>
  </body>
</html>