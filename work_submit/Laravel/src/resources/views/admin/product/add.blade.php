@php

//エラー時に保持する値の用途としての変数に直前でリクエストした値（old session）を代入
$old_category_id = old('category_id');
$old_name = old('name');
$old_price = old('price');

//選択肢selectのoption用
$option_value = [1 => 'ファッション', 2 => 'ホビー', 3 => '書籍'];

@endphp

<html>

<head>
  <title>商品追加</title>
  <link rel="stylesheet" href="{{ asset('/css/admin_product.css') }}">
  <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
</head>

<body>
  <div id="container">
    <form method="post" action="/admin/product" enctype="multipart/form-data">
      @csrf
      
      {{-- カテゴリー --}}
      <label class="input_label" for="category_id">カテゴリ</label>

      {{-- 通常時 --}}
      @if(!$old_category_id)
      <select class="text_input_w100" name="category_id" required>
        <option value="1">ファッション</option>
        <option value="2">ホビー</option>
        <option value="3">書籍</option>
      </select>

      {{-- バリデーションエラー（空欄・条件に合わない値入力）発生時 --}}
      @else
      <select class="text_input_w100" name="category_id" required>
        @for($i = 1; $i <=3; $i++)
          @if($old_category_id == $i)
          <option value="{{ $i }}" selected>{{ $option_value[$i] }}</option>
          @else
          <option value="{{ $i }}">{{ $option_value[$i] }}</option>
          @endif
        @endfor
      </select>
      @endif

      {{-- エラーメッセージ --}}
      @if ($errors->has('category_id'))
      <div class="error_msg">{{ $errors->first('category_id') }}</div>
      @endif

      <br>

      {{-- 商品名 --}}
      <label class="input_label" for="name">商品名</label>

      {{-- バリデーションエラー（空欄・条件に合わない値入力）発生時 + 通常時 --}}
      <input class="text_input_w100" type="text" name="name" value="{{ $old_name }}" required maxlength="255">

      {{-- エラーメッセージ --}}
      @if ($errors->has('name'))
      <div class="error_msg">{{ $errors->first('name') }}</div>
      @endif

      <br>

      {{-- 価格 --}}
      <label class="input_label" for="price">価格</label>

      {{-- バリデーションエラー（空欄・条件に合わない値入力）発生時 + 通常時 --}}
      <input class="text_input_w100" type="number" name="price" value="{{ $old_price }}" required min="0" max="999999999">

      {{-- エラーメッセージ --}}
      @if ($errors->has('price'))
      <div class="error_msg">{{ $errors->first('price') }}</div>
      @endif

      <br>

      {{-- 商品画像 --}}
      <label class="input_label" for="image_path">商品画像</label>
      <br>

      {{-- バリデーションエラー（空欄・条件に合わない値入力）発生時 + 通常時 --}}
      <input type="file" id="file" name="image_path" class="form-control" required>

      {{-- エラーメッセージ --}}
      @if ($errors->has('image_path'))
      <div class="error_msg">{{ $errors->first('image_path') }}</div>
      @endif

      <br>

      <input class="submit_btn" type="submit" value="登録">
    </form>
    <div class="back_btn">
      <a href="/admin">戻る</a>
    </div>
  </div>
</body>

</html>
