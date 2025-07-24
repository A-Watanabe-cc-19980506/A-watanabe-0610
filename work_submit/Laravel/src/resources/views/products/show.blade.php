@extends('layouts.app')
@section('title' , $product->name)
@section('css')
    <link rel="stylesheet" href="{{ asset('/css/show.css') }}">
@endsection

@section('content')
@include('components.header')

    <div id="container">
        <div class="product_detail">
            <div class="detail_left">
                <img src="{{ asset($product->image_path) }}" alt="{{$product->name}}" class="detail_image">
            </div>

            <div class="detail_right">
                <input type="hidden" id="hidden_product_id" data-product-id="{{ $product->id }}">
                <div>
                    <h2>{{$product->name}}</h2>
                </div>
                @if(Auth::check())
                    <span class="material-symbols-outlined fav_icon {{ $isFavorited ? 'fav_on' : '' }}" 
                        id="fav_icon"
                        data-toggle-url="{{ url('/api/favorite-toggle/' . $product->id) }}"
                        data-csrf-token="{{ csrf_token() }}">
                        favorite
                    </span>
                @endif
                <div>
                    <p><span class="price">¥{{ number_format(round($product->price * 1.1))}}</span>(税込)</p>
                </div>

                <div class="note">
                    <h4>注意事項</h4>
                    <p>発送にはご注文から最長で1週間かかります。</p>
                    <p>お住いの地域によっては、発送からご到着まで最長３日間かかります。</p>
                    <p>離島への発送は、別途料金をいただく場合がございます。</p>
                </div>

                <div class="buy">
                    @guest
                        <a href="#" onclick="alert('購入するにはログインが必要です。')">購入に進む</a>
                        @else
                        <a href="#">購入に進む</a>
                    @endguest
                </div>
            </div>
        </div>
    </div> 
@endsection
@section('js')
    <script src="{{ mix('js/app.js') }}"></script>
    <script src="{{ mix('js/favorite.js') }}"></script>
@endsection