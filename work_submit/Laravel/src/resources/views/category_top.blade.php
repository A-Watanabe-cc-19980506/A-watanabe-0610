<htaml>

    <head>
        <title>No Name</title>
        <link rel="stylesheet" href="{{ asset('css/top.css') }}">
        <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
    </head>

    <body>
        <header class="top_area category_top_area">
            @include('head')
        </header>
        <div id="container">
            <h1 style="text-align:center;">{{ $categories->category}}</h1>
            <div id="list_content">
                <div class="triple_div_parent">
                    @foreach ($products as $product)
                        <div class="triple_div_child">
                            <a class="product_link" href="{{ route('product.show', $product->id) }}">
                                <div class="product_list_div">
                                    <div class="product_upper">
                                        <img src="{{ Storage::url($product->image_path) }}" class="product_img">
                                    </div>
                                    <div class="product_bottom">
                                        <span class="product_name compact">{{ $product->name }}</span>&nbsp;&nbsp;
                                        <span class="product_price">¥{{ number_format($product->taxed_price) }}</span>
                                    </div>
                                </div>
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>


    </body>
</htaml>