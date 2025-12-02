<html>
  <head>
    <title>商品追加</title>
    <link rel="stylesheet" href="{{ asset('create.css') }}">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
  </head>
  <body>
    <div id="container">

      <form method="post" action="{{ route('admin.products.store') }}" enctype="multipart/form-data">
      @csrf
        <label class="input_label" for="category_id">カテゴリ</label>
        <br>
        <select class="text_input_w100" name="category_id" required>
    @foreach ($categories as $category)
        <option value="{{ $category->id }}"
            {{ old('category_id', $category->id == 1 ? 1 : null) == $category->id ? 'selected' : '' }}>
            {{ $category->name }}
        </option>
    @endforeach
         </select>
         @if ($errors->has('category_id'))
    <div class="error_msg">{{ $errors->first('category_id') }}</div>
         @endif
         <br>
        <label class="input_label" for="name">商品名</label>
        <br>
        <input class="text_input_w100" type="text" name="name" value="{{ old('name') }}" required maxlength="255">
        @if ($errors->has('name'))
        <div class="error_msg">{{ $errors->first('name') }}</div>
        @endif
        <br>
        <label class="input_label" for="price">価格</label>
        <br>
        <input class="text_input_w100" type="number" name="price" value="{{ old('price') }}" required min="0" max="999999999">
        @if ($errors->has('price'))
        <div class="error_msg">{{ $errors->first('price') }}</div>
        @endif
        <br>
        <label class="input_label" for="image">商品画像</label>
        <br>
        <input type="file" id="file" name="image" class="form-control" required>
        @if ($errors->has('image'))
        <div class="error_msg">{{ $errors->first('image') }}</div>
        @endif
        <br>
        <input class="submit_btn" type="submit" value="登録">
      </form>
      <div class="back_btn">
        <a href="{{ route('admin.index') }}">戻る</a>
      </div>  
    </div>
  </body>
</html>