@extends('layouts.tab')

@section('title', $category->name)

@section('head')
  <link rel="stylesheet" href="{{ asset('css/dashboard.css') }}">
@endsection

@section('content')
<div id="container">
  <h1 style="text-align:center;">{{ $category->name }}</h1>

  @forelse($products->chunk(3) as $row)
    <div class="triple_div_parent">
      @foreach($row as $product)
        <div class="triple_div_child">
          <a class="product_link" href="{{ route('products.show', $product->id) }}">
            <div class="product_upper_c">
              <img src="{{ $product->image_path ? asset('storage/'.$product->image_path) : asset('img/noimage.png') }}"
                   class="product_img"
                   alt="{{ $product->name }}">
            </div>
            <div class="product_bottom">
              <span>{{ \Illuminate\Support\Str::limit($product->name, 8, '…') }}</span>&nbsp;&nbsp;
              <span class="product_price">¥{{ number_format($product->taxed_price) }}</span>
            </div>
          </a>
        </div>
      @endforeach
    </div>
    @endforeach
</div>
@endsection
