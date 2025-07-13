@dd($favorite_products)
@extends('layouts.header')
@section('content')
    <h2>お気に入り商品一覧</h2>
    <ul>
        @forelse ($favorite_products as $product)
            <li>
                <a href="{{ route('products.show', $product->id) }}">
                    {{ $product->name }}
                </a>
            </li>
        @empty
            <li>お気に入り商品はありません。</li>
        @endforelse
    </ul>
@endsection