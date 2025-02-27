<!DOCTYPE html>
<html lang="ja">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="/css/style.css" rel="stylesheet">

    <title>No Name</title>
</head>

<body>
<div class="content active">
        <div class="product_list">
            @foreach ($ProductBook as $product)
            <div class="product_view">
                <a href="{{ route('productinfo', ['id' => $product->id]) }}">
                    <img src="{{ asset('storage/' . str_replace('public/', '', $product->image_path)) }}" alt="{{ $product->name }}" class="home_img">
                </a>
                <p>{{ $product->name }} \{{ number_format($product->price) }}</p>
            </div>
            @endforeach
        </div>
    </div>
</body>

</html>