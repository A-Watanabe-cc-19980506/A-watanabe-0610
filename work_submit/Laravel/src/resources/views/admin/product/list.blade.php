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
      <?php for($i = 0; $i < count($product_info['id']); $i++): ?>
        <tr>
          <td><?php echo $product_info['id'][$i]; ?></td>
          <td>
            <?php 
              if(mb_strlen($product_info['name'][$i],'UTF-8') > 7){
                $title = mb_substr($product_info['name'][$i],0,7);
                echo $title.'…' ;
              }else{
                echo  $product_info['name'][$i];}
            ?>
          </td>
          <td><?php echo $product_info['category'][$i]['category']; ?></td>
          <td><?php echo $product_info['price'][$i]; ?></td>
          <td><a href="{{ route('admin.products.show', ['product' => $product_info['id'][$i]]) }}">詳細</a></td>
          <td>
            <div class="blank"></div>
            <form method="post" action="{{ route('admin.products.destroy',['product' => $product_info['id'][$i]]) }}" enctype="multipart/form-data">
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