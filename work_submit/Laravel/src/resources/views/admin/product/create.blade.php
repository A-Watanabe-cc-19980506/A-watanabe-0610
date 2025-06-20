@extends('layouts.app')
@section('title' , '商品追加')
@section('css')
    <link rel="stylesheet" href="{{ asset('/css/admin_product.css') }}">
@endsection

@section('content')
  <div id="container">
    <!-- フォーム開始 -->
    <form method="post" action="{{ route('admin.product.store') }}" enctype="multipart/form-data">
      @csrf

      <!-- カテゴリ -->
      <label class="input_label" for="category_id">カテゴリ</label>
      <br>
      <select class="text_input_w100" name="category_id" required>
        @foreach($categories as $category)
        <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
          {{ $category->name }}
        </option>
        @endforeach
      </select>
      @if($errors->has('category_id'))
        @foreach($errors->get('category_id') as $message)
          <div class="error_msg"><span>{{$message}}</span></div>
        @endforeach
      @endif
      <br>

      <!-- 商品名 -->
      <label class="input_label" for="name">商品名</label>
      <br>
      <input class="text_input_w100" id="name" type="text" name="name" value="{{ old('name') }}" required maxlength="255">
      @if($errors->has('name'))
        @foreach($errors->get('name') as $message)
          <div class="error_msg"><span>{{$message}}</span></div>
        @endforeach
      @endif
      <br>

      <!-- 価格 -->
      <label class="input_label" for="price">価格</label>
      <br>
      <input class="text_input_w100" id="price" type="number" name="price" value="{{ old('price') }}" required min="0" max="999999999">
      @if($errors->has('price'))
        @foreach($errors->get('price') as $message)
          <div class="error_msg"><span>{{$message}}</span></div>
        @endforeach
      @endif
      <br>

      <!-- 商品画像 -->
      <label class="input_label" for="image_path">商品画像</label>
      <br>
      <input type="file" id="file" name="image_path" required>
      @if($errors->has('image_path'))
        @foreach($errors->get('image_path') as $message)
          <div class="error_msg"><span>{{$message}}</span></div>
        @endforeach
      @endif
      <br>

      <!-- 送信ボタン -->
      <input class="submit_btn" type="submit" value="登録">
    </form>

    <!-- 戻るボタン -->
    <div class="back_btn">
      <a href="{{ route('admin.index')}}">戻る</a>
    </div>  
  </div>
@endsection
