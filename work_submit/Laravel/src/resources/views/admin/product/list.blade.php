<html>

<head>
    <title>商品一覧</title>
    <link rel="stylesheet" href="{{ asset('css/admin_product.css') }}">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
</head>

<body>
    <table class="product_table">
        <tbody>
            <tr>
                <th>商品id</th>
                <th>商品名</th>
                <th>カテゴリ</th>
                <th>価格</th>
                <th>詳細</th>
                <th>削除</th>
            </tr>
            <tr>
                <td>2</td>
                <td>dsds</td>
                <td>ファッション</td>
                <td>321</td>
                <td><a href="https://work.code-strategy.app/work/laravel/admin/product/detail/2">詳細</a></td>
                <td><a href="https://work.code-strategy.app/work/laravel/admin/product/delete/2"
                        onclick="return confirm('削除しますか?')">削除</a></td>
            </tr>
            <tr>
                <td>3</td>
                <td>テスト</td>
                <td>ファッション</td>
                <td>500</td>
                <td><a href="https://work.code-strategy.app/work/laravel/admin/product/detail/3">詳細</a></td>
                <td><a href="https://work.code-strategy.app/work/laravel/admin/product/delete/3"
                        onclick="return confirm('削除しますか?')">削除</a></td>
            </tr>
        </tbody>
    </table>
    <a href="{{ Route('admin.index') }}">戻る</a>

</body>

</html>