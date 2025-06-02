@extends('layouts.add_template')
@section('title', '商品詳細')
@section('css', asset('css/admin_product.css'))
@section('method', "post")
@section('action', route('admin.product.add_table'))
@section('code')
  <label class="input_label" for="category_id">カテゴリ</label>
  <br>
  <select class="text_input_w100" name="category_id" required>
    <option value="1" @if (old('category_id') == '1') selected @endif>ファッション</option>
    <option value="2" @if (old('category_id') == '2') selected @endif>ホビー</option>
    <option value="3" @if (old('category_id') == '3') selected @endif>書籍</option>
  </select>
  @error('category_id')
    <li class="error_msg">
    {{ $message }}
    </li>
  @enderror
  <br>
  <label class="input_label" for="name">商品名</label>
  <br>
  <input class="text_input_w100" type="text" name="name" required maxlength="255" value="{{ old('name') }}">
  @error('name')
    <li class="error_msg">
    {{ $message }}
    </li>
  @enderror
  <br>
  <label class="input_label" for="price">価格</label>
  <br>
  <input class="text_input_w100" type="number" name="price" required min="0" max="999999999" value="{{ old('price') }}">
  @error('price')
    <li class="error_msg">
    {{ $message }}
    </li>
  @enderror
  <br>
  <label class="input_label" for="image_path">商品画像</label>
  <br>
  <input type="file" id="file" name="image_path" class="form-control" required>
  @error('image_path')
    <li class="error_msg">
    {{ $message }}
    </li>
  @enderror
  <br>
  <input class="submit_btn" type="submit" value="登録">
@endsection
@section('href', Route('admin.index'))