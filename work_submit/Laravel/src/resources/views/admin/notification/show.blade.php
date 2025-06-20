@extends('layouts.app')
@section('title' , 'お知らせ詳細')
@section('css')
    <link rel="stylesheet" href="{{ asset('css/admin_product.css') }}">
@endsection

@section('content')
<div id="container">
<form method="post" action="{{ route('admin.notification.update', $notification) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT') 
        <label class="input_label" for="title">タイトル</label>
        <br>
        <input class="text_input_w100" type="text" name="title" value="{{ strlen(old('title')) ? old('title') : $notification->title }}" required maxlength="255">
        <br>
        @error('title')
          <div class="error_msg">{{ $message }}</div>
        @enderror
        <label class="input_label" for="text">お知らせ内容</label>
        <br>
        <textarea  style="height:200px; resize: none;" class="text_input_w100" type="text" name="text" required maxlength="255">{{ strlen(old('text')) ? old('text') : $notification->text }}</textarea>
        @error('text')
          <div class="error_msg">{{ $message }}</div>
        @enderror
        <label class="input_label" for="start_at">開始日</label>
        <br>
        <input class="text_input_w100" type="date" name="start_at" value="{{ strlen(old('start_at')) ? old('start_at') : optional($notification->start_at)->format('Y-m-d') }}" required>
        <br>
        @error('start_at')
          <div class="error_msg">{{ $message }}</div>
        @enderror
        <label class="input_label" for="end_at">終了日</label>
        <br>
        <input class="text_input_w100" type="date" name="end_at" value="{{ strlen(old('end_at')) ? old('end_at') : optional($notification->end_at)->format('Y-m-d') }}" required>
        <br>
        @error('end_at')
          <div class="error_msg">{{ $message }}</div>
        @enderror  
        <input class="submit_btn" type="submit" value="更新">
      </form>
      <div class="back_btn">
        <a href="{{ route('admin.notification.index') }}">戻る</a>
      </div>  
@endsection