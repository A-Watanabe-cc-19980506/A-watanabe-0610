@extends('layouts.app')
@section('title' , '管理画面トップ')
@section('css')
    <link rel="stylesheet" href="{{ asset('css/admin.css') }}">
@endsection

@section('content')
  <div id="container">
    <div class="btns">
      <a class="btn_product" href="{{ route('admin.product.create') }}">商品登録</a>
    </div>  
    <div class="btns">
      <a class="btn_product" href="{{ route('admin.product.index') }}">商品一覧</a>
    </div>  
    <div class="btns">
      <a class="btn_notification" href="{{ route('admin.notification.create') }}">お知らせ登録</a>
    </div>  
    <div class="btns">
      <a class="btn_notification" href="{{ route('admin.notification.index') }}">お知らせ一覧</a>
    </div>  
    <div class="btns">
      <a class="btn_user_index" href="{{ route('home') }}">ユーザー画面</a>
    </div>  
  </div>
@endsection