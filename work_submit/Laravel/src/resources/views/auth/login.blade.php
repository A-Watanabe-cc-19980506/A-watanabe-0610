@extends('layouts.app')
@section('title', 'ログイン')
@section('head')
  <link rel="stylesheet" href="{{ asset('css/login.css') }}?v=1.1">
@endsection
@section('content')
<div id="container">
  <p class="title">ログイン</p>
  @if ($errors->has('email') || $errors->has('password'))
  <div class="error_msg">
    <p>入力された情報に誤りがあります。</p>
  </div>
  @endif
  <form method="POST" action="{{ route('login.submit') }}">
    @csrf
    <label class="input_label" for="email">メールアドレス</label><br>
    <input class="text_input" style="margin-bottom:20px;" id="email" type="email" name="email" value="{{ old('email') }}" required><br>

    <label class="input_label" for="password">パスワード</label><br>
    <input class="text_input" id="password" type="password" name="password" required><br>

    <input class="submit_btn" type="submit" value="ログイン">
  </form>

  <a class="regist_link" href="{{ route('register.form') }}">会員登録がまだの方はコチラ</a>
</div>
@endsection
