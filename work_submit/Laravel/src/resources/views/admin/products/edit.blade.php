<html>
  <head>
    <meta charset="utf-8">
    <title>商品編集</title>
    <link rel="stylesheet" href="{{ asset('css/admin_product.css') }}">
  </head>
  <body>
    <div id="container">
      <h2>商品編集</h2>

      <form method="POST" action="{{ route('admin.products.update', $product->id) }}">
        @csrf
        @method('PUT')

        <div class="product_div">
          <label class="input_label">商品名</label>
          <input type="text" name="name" value="{{ old('name', $product->name) }}" class="text_input_w100">
          @error('name')
            <p class="error_message">{{ $message }}</p>
          @enderror
        </div>

        <div class="product_div">
          <label class="input_label">カテゴリ</label>
          <select name="category_id" class="text_input_w100">
            @foreach ($categories as $category)
              <option value="{{ $category->id }}"
                {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                {{ $category->name }}
              </option>
            @endforeach
          </select>
          @error('category_id')
            <p class="error_message">{{ $message }}</p>
          @enderror
        </div>

        <div class="product_div">
          <label class="input_label">価格</label>
          <input type="number" name="price" value="{{ old('price', $product->price) }}" class="text_input_w100">
          @error('price')
            <p class="error_message">{{ $message }}</p>
          @enderror
        </div>

        <button type="submit" class="submit_btn">更新</button>
      </form>

      <div class="back_btn">
        <a href="{{ route('admin.products.index') }}">戻る</a>
      </div>
    </div>
  </body>
</html>
