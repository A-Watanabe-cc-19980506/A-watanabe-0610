@extends('layouts.add_template')
@section('title', '商品詳細')
@section('css', asset('css/admin_product.css'))
@section('method', "POST")
@section('action', route('admin.product.update', $products->id))
@section('code')
    @method('PUT')
    <label class="input_label" for="name">商品名</label>
    <input type="text" class="text_input_w100" name="name" id="name" value="{{ $products->name }}" required=""
        maxlength="255">
    @error('name')
        <li class="error_msg">
            {{ $message }}
        </li>
    @enderror
    <br>
    <label class="input_label" for="price">値段</label>
    <input type="number" class="text_input_w100" name="price" id="price" value="{{ $products->price }}" required="" min="0"
        max="999999999">
    @error('price')
        <li class="error_msg">
            {{ $message }}
        </li>
    @enderror
    <br>
    <p class="label">カテゴリ</p>
    <span>ファッション</span>
    <input type="hidden" name="category_id" value="{{$products->category_id}}">
    <input type="hidden" name="image_path" value="{{$products->image_path}}">
    <br>
    <p class="label" style="margin-top:30px;">商品画像</p>
    <img src="{{ asset('storage/' . $products->image_path) }}" alt="{{ $products->image_path }}" class="product_div">
    <br>
    <input class="submit_btn" type="submit" value="更新">
@endsection
@section('href', Route('admin.product.list'))