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
      <?php for($i = 0; $i < count($Product_info['id_data']); $i++): ?>
        <tr>
          <td><?php echo $Product_info['id_data'][$i]; ?></td>
          <td>
            <?php 
              if(mb_strlen($Product_info['name_data'][$i],'UTF-8') > 7){
                $title = mb_substr($Product_info['name_data'][$i],0,7);
                echo $title.'…' ;
              }else{
                echo  $Product_info['name_data'][$i];}
            ?>
          </td>
          <td><?php echo $Product_info['price_data'][$i]; ?></td>
          <td><?php echo $Product_info['category_name'][$i]['category']; ?></td>
          <td><a href="{{ route('admin.product.detail',"id=$i")}}">詳細</a></td>
          <td>
            <div class="blank"></div>
            <form method="post" action="{{ route('admin.product.delete',"id=$i")}}" enctype="multipart/form-data">
              @csrf
              <input class="delete" type="submit" value="削除" onclick="return confirm('削除しますか？')">
            </form>
          </td>
        </tr>
      <?php endfor;?>
    </table>
    <a href="{{ route('admin.back')}}">戻る</a>
  </body>
  <script src="{{ asset('/js/delete_product.js') }}"></script>
</html>