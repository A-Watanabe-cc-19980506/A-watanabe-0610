@extends('layouts.app')
@section('title' , '商品一覧')
@section('css')
    <link rel="stylesheet" href="{{ asset('/css/admin_product.css') }}">
@endsection

@section('content')
  <table class="product_table">
    <tr>
      <th><b>商品id</b></th>
      <th><b>商品名</b></th>
      <th><b>カテゴリ</b></th>
      <th><b>価格</b></th>
      <th><b>詳細</b></th>
      <th><b>削除</b></th>
    </tr>            
    @foreach($products as $product)
      <tr>
        <td>{{ $product->id }}</td>
        <td>{{ Str::limit($product->name, 30) }}</td>
        <td>{{ $product->category->name ?? '未分類' }}</td>
        <td>{{ $product->price }}</td>
        <td>
          <a href="{{ route('admin.product.show', $product->id) }}">詳細</a>
        </td>
        <td>
          <form action="{{ route('admin.product.destroy', $product->id) }}" method="POST" onsubmit="return confirm('削除しますか?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="link-button">削除</button>
          </form>
        </td>
      </tr>
    @endforeach
  </table>
  <a href="{{ route('admin.index') }}">戻る</a>
@endsection