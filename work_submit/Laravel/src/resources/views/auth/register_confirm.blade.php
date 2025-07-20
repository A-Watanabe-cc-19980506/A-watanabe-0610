@extends('layouts.app')
@section('title', '確認ページ')
@section('head')
  <link rel="stylesheet" href="{{ asset('css/registration.css') }}">
@endsection
@section('content')
<div id="container">
  <p class="title">以下の内容で登録します。お間違いないですか？</p>

  <div class="input_row">
    <div class="input_part">
      <div class="div_w_95">
        <label class="input_label">セイ</label>
        <input class="text_input" value="{{ $data['last_name_kana'] }}" type="text" readonly>
      </div>
      <div class="div_w_5"></div>
    </div>
    <div class="input_part">
      <div class="div_w_5"></div>
      <div class="div_w_95">
        <label class="input_label">メイ</label>
        <input class="text_input" value="{{ $data['first_name_kana'] }}" type="text" readonly>
      </div>
    </div>
  </div>

  <div class="input_row">
    <div class="input_part">
      <div class="div_w_95">
        <label class="input_label">姓</label>
        <input class="text_input" value="{{ $data['last_name'] }}" type="text" readonly>
      </div>
      <div class="div_w_5"></div>
    </div>
    <div class="input_part">
      <div class="div_w_5"></div>
      <div class="div_w_95">
        <label class="input_label">名</label>
        <input class="text_input" value="{{ $data['first_name'] }}" type="text" readonly>
      </div>
    </div>
  </div>

  <label class="input_label">メールアドレス</label>
  <input class="text_input_w100" value="{{ $data['email'] }}" type="email" readonly>

  <form method="POST" action="{{ route('register.complete') }}">
    @csrf
    <input type="hidden" name="last_name_kana" value="{{ $data['last_name_kana'] }}">
    <input type="hidden" name="first_name_kana" value="{{ $data['first_name_kana'] }}">
    <input type="hidden" name="last_name" value="{{ $data['last_name'] }}">
    <input type="hidden" name="first_name" value="{{ $data['first_name'] }}">
    <input type="hidden" name="email" value="{{ $data['email'] }}">
    <input type="hidden" name="password" value="{{ $data['password'] }}">
    <input class="submit_btn" type="submit" value="登録">
  </form>

  <form method="POST" action="{{ route('register.back') }}">
    @csrf
    <input type="hidden" name="sei" value="{{ $data['last_name_kana'] }}">
    <input type="hidden" name="mei" value="{{ $data['first_name_kana'] }}">
    <input type="hidden" name="last_name" value="{{ $data['last_name'] }}">
    <input type="hidden" name="first_name" value="{{ $data['first_name'] }}">
    <input type="hidden" name="email" value="{{ $data['email'] }}">
    <div class="back_btn">
    <button type="submit">戻る</button>
    </div>
 </form>
</div>
@endsection
