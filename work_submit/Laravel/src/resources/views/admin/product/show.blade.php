@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('css/admin_product.css') }}?v={{ time() }}">
@endsection

@section('content')
<div id="container">
    <form method="POST" action="{{ route('admin.product.update', $product->id) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <label class="input_label" for="name">商品名</label>
        <input type="text" class="text_input_w100" name="name" id="name" value="{{ $product->name }}" required maxlength="255">
        @error('name')
        <p class="error_msg">・{{ $message }}</p>
        @enderror
        <br>

        <label class="input_label" for="price">値段</label>
        <input type="number" class="text_input_w100" name="price" id="price" value="{{ $product->price }}" required min="0" max="999999999">
        @error('price')
        <p class="error_msg">・{{ $message }}</p>
        @enderror
        <br>

        <p class="label">カテゴリ</p>
        <span>{{ $product->category->category }}</span>
        <input type="hidden" name="category_id" value="{{ $product->category_id }}">
        @error('category_id')
        <p class="error_msg">・{{ $message }}</p>
        @enderror
        <br>

        <p class="label" style="margin-top:30px;">商品画像</p>
        @if ($product->image_path)
        <img src="{{ asset('storage/product/' . $product->image_path) }}" alt="{{ $product->name }}" class="product_div">
        @else
        <p>画像なし</p>
        @endif
        <br>

        <input class="submit_btn" type="submit" value="更新">
    </form>

    <div class="back_btn">
        <a href="{{ route('admin.product.index') }}">戻る</a>
    </div>
</div>
@endsection