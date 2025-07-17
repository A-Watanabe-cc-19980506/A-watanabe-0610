@extends('layouts.app')

@section('title', 'ユーザー画面')

@section('head')
    <link rel="stylesheet" href="{{ asset('css/header.css') }}">
@endsection

@section('content')
<header class="top_area">
  <div class="header_list">
    <div class="start-section">
      <a href="{{ url('dashboard') }}">
        <img src="{{ asset('img/category/logo.png') }}" alt="ロゴ画像" class="logo">
      </a>
    </div>
    <div class="center-section"></div>
    <div class="end-section">
      <ul class="header_ul">
        <li class="header_li"><a class="li_a" href="{{ url('/work/laravel/notification/list') }}">お知らせ</a></li>
        <li class="header_li"><a class="li_a" href="{{ url('/work/laravel/login') }}">ログイン</a></li>
        <li class="header_li"><a class="li_a" href="{{ url('/work/laravel/registration/index') }}">会員登録</a></li>
      </ul>
    </div>
  </div>
  <div class="products_tub_list">
    <input id="list" type="radio" name="tab_item" checked>
    <label class="tab_label" for="list">一覧</label>
    <input id="favorite" type="radio" name="tab_item">
    <label class="tab_label" for="favorite">お気に入り</label>
    <input id="category" type="radio" name="tab_item">
    <label class="tab_label" for="category">カテゴリ別</label>
  </div>
</header>
@endsection
