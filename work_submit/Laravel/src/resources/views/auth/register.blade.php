@extends('layouts.app')
@section('title', '会員登録ページ')
@section('head')
  <link rel="stylesheet" href="{{ asset('css/registration.css') }}">
@endsection
@section('content')
<div id="container">
  <p class="title">会員登録</p>
  <form method="POST" action="{{ route('register.confirm') }}">
    @csrf
    <div class="input_row">
      <div class="input_part">
        <div class="div_w_95">
          <label class="input_label" for="last_name_kana">セイ</label>
          <input class="text_input" type="text" value="{{ old('last_name_kana') }}" name="last_name_kana" id="last_name_kana" required maxlength="30">
          @error('last_name_kana') <div class="error_msg">{{ $message }}</div> @enderror
        </div>
        <div class="div_w_5"></div>
      </div>
      <div class="input_part">
        <div class="div_w_5"></div>
        <div class="div_w_95">
          <label class="input_label" for="first_name_kana">メイ</label>
          <input class="text_input" type="text" value="{{ old('first_name_kana') }}" name="first_name_kana" id="first_name_kana" required maxlength="30">
          @error('first_name_kana') <div class="error_msg">{{ $message }}</div> @enderror
        </div>
      </div>
    </div>

    <div class="input_row">
      <div class="input_part">
        <div class="div_w_95">
          <label class="input_label" for="last_name">姓</label>
          <input class="text_input" type="text" value="{{ old('last_name') }}" name="last_name" id="last_name" required maxlength="30">
          @error('last_name') <div class="error_msg">{{ $message }}</div> @enderror
        </div>
        <div class="div_w_5"></div>
      </div>
      <div class="input_part">
        <div class="div_w_5"></div>
        <div class="div_w_95">
          <label class="input_label" for="first_name">名</label>
          <input class="text_input" type="text" value="{{ old('first_name') }}" name="first_name" id="first_name" required maxlength="30">
          @error('first_name') <div class="error_msg">{{ $message }}</div> @enderror
        </div>
      </div>
    </div>

    <label class="input_label" for="email">メールアドレス</label>
    <input class="text_input_w100" id="email" type="email" value="{{ old('email') }}" name="email" required>
    @error('email') <div class="error_msg">{{ $message }}</div> @enderror

    <label class="input_label" for="password">パスワード</label>
    <input class="text_input_w100" id="password" type="password" name="password" required>
    @error('password') <div class="error_msg">{{ $message }}</div> @enderror

    <input class="submit_btn" type="submit" value="送信">
  </form>
</div>
@endsection
