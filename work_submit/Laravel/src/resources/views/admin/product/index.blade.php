@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{ asset('css/admin_product.css') }}?v={{ time() }}">
@endsection

@section('content')
<table class="product_table">
    <tr>
        <th>商品id</th>
        <th>商品名</th>
        <th>カテゴリ</th>
        <th>価格</th>
        <th>詳細</th>
        <th>削除</th>
    </tr>
    @foreach($products as $product)
    <tr>
        <td>{{ $product->id }}</td>
        <td><span class="p_limit">{{ $product->name }}</span></td>
        <td>{{ $product->category->category }}</td>
        <td>{{ $product->price }}円</td>
        <td>
            <a href="{{ route('admin.product.show', $product->id) }}">詳細</a>
        </td>
        <td>
            <a href="#" onclick="event.preventDefault(); if(confirm('削除してもよろしいですか？')) { document.getElementById('delete-form-{{ $product->id }}').submit(); }">削除</a>
            <form id="delete-form-{{ $product->id }}" action="{{ route('admin.product.destroy', $product->id) }}" method="POST" style="display: none;">
                @csrf
                @method('DELETE')
            </form>
        </td>
    </tr>
    @endforeach
</table>

<div class="back_btn_p">
    <a href="{{ route('admin.index') }}">戻る</a>
</div>
</div>
@endsection