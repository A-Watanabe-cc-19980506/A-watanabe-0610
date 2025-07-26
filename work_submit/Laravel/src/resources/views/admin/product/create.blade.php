@extends('layouts.app')

@section('title', '商品追加')

@section('head')
  <link rel="stylesheet" href="{{ asset('css/laravel/admin_product.css') }}">
@endsection

@section('content')
<div id="container">
  <form method="POST" action="{{ route('admin.products.store') }}" enctype="multipart/form-data">
    @csrf

    <label class="input_label" for="category_id">カテゴリ</label><br>
    <select class="text_input_w100" name="category" required>
      @foreach ($categories as $category)
        <option value="{{ $category['id'] }}">{{ $category['name'] }}</option>
      @endforeach
    </select><br>

    <label class="input_label" for="name">商品名</label><br>
    <input class="text_input_w100" type="text" name="name" value="{{ old('name') }}" required maxlength="255"><br>

    <label class="input_label" for="price">価格</label><br>
    <input class="text_input_w100" type="number" name="price" value="{{ old('price') }}" required min="0" max="999999999"><br>

    <label class="input_label" for="image_path">商品画像</label><br>
    <input type="file" name="image" class="form-control" required><br>

    <input class="submit_btn" type="submit" value="登録">
  </form>

  <div class="back_btn">
    <a href="{{ route('admin.index') }}">戻る</a>
  </div>
</div>
@endsection
