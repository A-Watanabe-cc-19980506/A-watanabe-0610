@extends('layouts.app')
@section('title' , 'お知らせ追加')
@section('css')
    <link rel="stylesheet" href="{{ asset('css/admin_product.css') }}">
@endsection

@section('content')
  <div id="container">
    <form method="post" action="{{ route('admin.notification.store') }}" enctype="multipart/form-data">
      @csrf
      <label class="input_label" for="title">タイトル</label>
      <br>
      <input class="text_input_w100" type="text" name="title" required maxlength="255" value="{{ old('title') }}"></input>
      @error('title')
        <div class="error_msg">{{ $message }}</div>
      @enderror
        
      <label class="input_label" for="text">お知らせ内容</label>
      <br>
      <textarea style="height:70px" class="text_input_w100" type="text" name="text" required maxlength="255">{{ old('text') }}</textarea>
      @error('text')
        <div class="error_msg">{{ $message }}</div>
      @enderror

      <label class="input_label" for="start_at">お知らせ開始日</label>
      <br>
      <input class="text_input_w100" type="date" name="start_at" required value="{{ old('start_at') }}">
      <br>
      @error('start_at')
        <div class="error_msg">{{ $message }}</div>
      @enderror

      <label class="input_label" for="end_at">お知らせ終了日</label>
      <br>
      <input class="text_input_w100" type="date" name="end_at" required value="{{ old('end_at') }}" after_or_equal:start_at>
      <br> 
      @error('end_at')
        <div class="error_msg">{{ $message }}</div>
      @enderror
        
      <input class="submit_btn" type="submit" value="登録">
    </form>
    <div class="back_btn">
      <a href="{{ route('admin.index') }}">戻る</a>
    </div>  
  </div>
@endsection