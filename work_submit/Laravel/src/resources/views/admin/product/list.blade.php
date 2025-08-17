<html>
  <head>
    <title>商品一覧</title>
    <link rel="stylesheet" href="{{ asset('/css/product_list.css') }}">
    <meta name="viewport" content="width=device-width,initial-scale=1.0,minimum-scale=1.0">
  </head>
  <body>
    <table class="product_table">
      <tr>
        <th>商品id</th>
        <th>商品名</th>
        <th>カテゴリ</th>
        <th>価格</th>
        <th>詳細</th>
        <th>削除</th>
      </tr>
      <?php for($i = 0; $i < count($productInfo['id']); $i++): ?>
        <tr>
          <td><?php echo $productInfo['id'][$i]['id']; ?></td>
          <td>
            <?php 
              if(mb_strlen($productInfo['name'][$i]['name'],'UTF-8') > 7){
                $title = mb_substr($productInfo['name'][$i]['name'],0,7);
                echo $title.'…' ;
              }else{
                echo  $productInfo['name'][$i]['name'];}
            ?>
          </td>
          <td><?php echo $productInfo['category'][$i]; ?></td>
          <td><?php echo $productInfo['price'][$i]['price']; ?></td>
          <td><a href="{{ route('admin.products.show', ['product' => $productInfo['id'][$i]['id']]) }}">詳細</a></td>
          <td>
            <div class="blank"></div>
            <form method="post" action="{{ route('admin.products.destroy',['product' => $productInfo['id'][$i]['id']]) }}" enctype="multipart/form-data">
              @csrf
              @method('DELETE')
              <input class="delete" type="submit" value="削除" onclick="return confirm('削除しますか？')">
            </form>
          </td>
        </tr>
      <?php endfor;?>
    </table>
    <a href="{{ route('admin.index')}}">戻る</a>
  </body>
</html>