@php
  $catImages = [1 => 'fashion.jpg', 2 => 'toys.jpg', 3 => 'books.jpg'];
@endphp

<div class="triple_div_parent">
  @foreach ($categories as $category)
    <div class="triple_div_child">
      <a class="product_link" href="{{ route('categories.products', $category->id) }}">
        <div class="product_upper_c">
          <div class="img_space"></div>
          <img
            src="{{ asset('img/category/' . ($catImages[$category->id] ?? 'noimage.jpg')) }}"
            class="product_img"
            alt="{{ $category->name }}">
          <div class="img_space"></div>
        </div>
        <div class="product_bottom">
          <span>{{ $category->name }}</span>
        </div>
      </a>
    </div>
  @endforeach
</div>
