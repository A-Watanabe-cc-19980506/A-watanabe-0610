@extends('layouts.app')

@section('title', '商品詳細')

@section('head')
  <link rel="stylesheet" href="{{ asset('css/admin/product.css') }}">
@endsection

@section('content')
<div id="container">
  <form method="POST" action="{{ route('admin.products.update', ['product' => $product->id]) }}" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <label class="input_label" for="name">商品名</label>
    <input type="text" class="text_input_w100" name="name" id="name" value="{{ $product->name }}" required maxlength="255">
    @error('name')
      <div class="error_msg">{{ $message }}</div>
    @enderror
    <br>

    <label class="input_label" for="price">値段</label>
    <input type="number" class="text_input_w100" name="price" id="price" value="{{ $product->price }}" required min="0" max="999999999">
    @error('price')
      <div class="error_msg">{{ $message }}</div>
    @enderror
    <br>

    <p class="label">カテゴリ</p>
    <span>{{ $product->category->name }}</span>
    <input type="hidden" name="id" value="{{ $product->id }}">
    <br>

    <p class="label" style="margin-top:30px;">商品画像</p>
    @if ($product->image_path)
      <img src="{{ asset('storage/' . $product->image_path) }}" alt="{{ $product->name }}" class="product_div">
    @endif
    @error('image_path')
      <div class="error_msg">{{ $message }}</div>
    @enderror
    <br>

    <input class="submit_btn" type="submit" value="更新">
  </form>

  <div class="back_btn">
    <a href="{{ route('admin.products.index') }}">戻る</a>
  </div>
</div>
@endsection
