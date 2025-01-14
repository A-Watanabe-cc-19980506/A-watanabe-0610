<main class="products-list__container">
  <div class="products-list">
    @foreach($categories as $category)
      <div class="product-item__container">
        <a href="{{ route('product.category.list', $category->id ) }}" class="product-item__link">
          <div class="product-item__content">
            <div class="product-item__image-container">
              <img src="{{ asset( $category->category_img_path ) }}" class="product-item__image">
            </div>
            <div class="product-item__text-container">
              <span>{{ $category->category }}</span>
            </div>
          </div>
        </a>
      </div>
    @endforeach
  </div>
</main>