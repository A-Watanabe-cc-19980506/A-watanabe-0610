@extends('layouts.app')

@section('title', '商品一覧')

@section('head')
<link rel="stylesheet" href="{{ asset('css/admin/product.css') }}?v=1.5">
@endsection

@section('content')
<table class="product_table">
  <thead>
    <tr>
      <th>商品ID</th>
      <th>商品名</th>
      <th>カテゴリ</th>
      <th>価格</th>
      <th>詳細</th>
      <th>削除</th>
    </tr>
  </thead>
  <tbody>
    @foreach ($products as $product)
    <tr>
      <td>{{ $product->id }}</td>
      <td>{{ \Illuminate\Support\Str::limit($product->name, 30, '…') }}</td>
      <td>{{ $product->category->name ?? '不明' }}</td>
      <td>{{ $product->price }}円</td>
      <td>
        <a href="{{ route('admin.products.show', $product) }}">詳細</a>
      </td>
      <td>
        <form action="{{ route('admin.products.destroy', $product) }}" method="POST" onsubmit="return confirm('削除しますか?')">
         @csrf
         @method('DELETE')
         <button type="submit" class="delete_btn">削除</button>
        </form>
      </td>
    </tr>
    @endforeach
  </tbody>
</table>

<div>
  <a href="{{ route('admin.index') }}">戻る</a>
</div>
@endsection
