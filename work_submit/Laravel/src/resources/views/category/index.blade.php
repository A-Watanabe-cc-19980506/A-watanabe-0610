@extends('layouts.app')
@section('title' , 'No Name')
@section('css')
    <link rel="stylesheet" href="{{ asset('/css/top.css') }}">
@endsection

@section('content')
@include('components.header')
    <div id="container">
        <h1 style="text-align:center;">{{$category->name}}</h1>
        @foreach($products as $product)
        @if ($loop->index % 3 == 0)
        <div class="triple_div">
            @endif
            <div class="triple_div_child">
                <a class="product_link" href="{{ route('products.show', $product->id) }}">
                    <div class="product_upper">
                        <img src="{{ asset($category->category_img_path) }}" alt="{{$category->name}}" class="product_img">
                    </div>
                    <div class="product_bottom">
                        <span>{{Str::limit($product->name, 10, '...')}}</span>&nbsp;&nbsp;
                        <span class="product_price">&yen;{{number_format($product->getTaxedPriceAttribute())}}</span>
                    </div>
                </a>
            </div>
            @if ($loop->index % 3 == 2 || $loop->last)
        </div>
        @endif
        @endforeach
    </div>
@endsection