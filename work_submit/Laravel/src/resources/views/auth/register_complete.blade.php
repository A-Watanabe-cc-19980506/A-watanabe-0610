@extends('layouts.app')
@section('title', '登録完了ページ')
@section('head')
  <link rel="stylesheet" href="{{ asset('css/registration.css') }}">
@endsection
@section('content')
<div id="container">
  <p class="title">ユーザー登録が完了しました。</p>

  <div class="top_btn">
    <a href="{{ url('dashboard') }}">トップへ戻る</a>
  </div>
  <div class="login_btn">
    <a href="{{ route('login') }}">ログイン</a>
  </div>
</div>
@endsection
