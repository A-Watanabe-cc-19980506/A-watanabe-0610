<html>
    <head>
        <title>商品一覧</title>
        <link rel="stylesheet" href="{{ asset('css/product.css') }}">
    </head>
    <body>
        <table class="products_table">
            <thead>
                <tr>
                    <th style="text-align: left; padding-right: 40px;">商品名</th>
                    <th style="text-align: left; padding-right: 40px;">カテゴリ</th>
                    <th style="text-align: left; padding-right: 40px;">価格</th>
                    <th style="text-align: left; padding-right: 40px;">詳細</th>
                </tr>
            </thead>
            <tbody>
                @forelse($products as $product)
                <tr>
                    <td>{{ $product->name }}</td>
                    <td>{{ $product->category->category ?? '未設定' }}</td>
                    <td>¥{{ number_format($product->price) }}</td>
                    <td>
                        {{-- 一般ユーザー用の詳細ルートに飛ばす --}}
                        <a href="{{ route('product.detail', $product->id) }}">詳細</a>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="4">商品がありません。</td>
                </tr>
                @endforelse
            </tbody>
        </table>
        <a href="/">トップに戻る</a>
    </body>
</html>
