@extends('layouts.user')

@section('title', 'ユーザー画面')

@section('head')
  <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}?v=2.4">
@endsection

@section('content')
<div id="container">
  <div id="list_content">
    @include('user.partials._product_grid', ['products' => $products])
  </div>
  <div id="favorite_content" style="display:none;">
    @guest
      <p>お気に入り機能はログインするとご利用できます。</p>
    @endguest
  </div>

  <div id="category_content" style="display:none;">
    @include('user.partials._category_grid', ['categories' => $categories])
  </div>
</div>
@endsection

@section('script')
  <script src="{{ asset('js/tabs-ajax.js') }}"></script>
@endsection
