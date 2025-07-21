@extends('layouts.app')
@section('title' , '商品詳細')
@section('css')
    <link rel="stylesheet" href="{{ asset('css/product_detail.css') }}">
@endsection

@section('content')
  <div class="container">
    <form method="POST" action="{{ route('admin.product.update', $product->id) }}"> 
      @csrf
      @method('PATCH')
      <label class="input_label" for="name">商品名</label>
      <input class="text_input_w100" type="text" name="name" id="name" required maxlength="255" value="{{ old('name', $product->name) }}">
      @if($errors->has('name'))
        @foreach($errors->get('name') as $message)
          <div class="error_msg"><span>{{$message}}</span></div>
        @endforeach
      @endif

      <label class="input_label" for="price">値段</label>
      <input class="text_input_w100" type="text" name="price" id="price" required min="0" max="999999999" value="{{ old('price', $product->price) }}">
      @if($errors->has('price'))
        @foreach($errors->get('price') as $message)
          <div class="error_msg"><span>{{$message}}</span></div>
        @endforeach
      @endif

      <p class="label">カテゴリ</p>
      <span class="category">{{ $product->category->name ?? '未分類' }}</span>

      <p class="label" style="margin-top: 30px;">商品画像</p>
      <img src="{{ asset($product->image_path) }}" class="product_div">
      
      <input class="submit_btn" type="submit" value="更新">
    </form>
    <div class="back_btn">
      <a href="{{ route('admin.product.index') }}">戻る</a>
    </div>
  </div>
@endsection
