@extends('layouts.app')

@section('title', '管理画面トップ')

@section('head')
    <link rel="stylesheet" href="{{ asset('css/top.css') }}">
@endsection

@section('content')
<div id="container">
  <div class="btns">
    <a class="btn_product" href="{{ route('admin.products.add') }}">商品登録</a>
  </div>
  <div class="btns">
    <a class="btn_product" href="#">商品一覧</a>
  </div>
  <div class="btns">
    <a class="btn_notification" href="#">お知らせ登録</a>
  </div>
  <div class="btns">
    <a class="btn_notification" href="#">お知らせ一覧</a>
  </div>
  <div class="btns">
    <a class="btn_user_index" href="#">ユーザー画面</a>
  </div>
</div>
@endsection
