<h1>商品一覧</h1>

@foreach ($products as $product)
  <div>
    <a href="/products/{{ $product->id }}">
      {{ $product->name }}（¥{{ number_format($product->price) }}）
    </a>
  </div>
@endforeach