const fav_icon = document.getElementById('fav_icon');

function fav_change() {
    fav_icon.classList.toggle("active");
};

$(document).ready(function() {
	// お気に入り登録ボタンのdom取得
  let $fav_icon = $('#fav_icon');

  // お気に入り登録ボタンを押した時の処理
  $fav_icon.on('click',function() {
    let $product_id = $('#hidden_product_id').data('product-id');
    let request_url = '/api/favorite/store';
    //連続クリック防止の実装
    fav_icon.inert = true;

    $.ajax({
      url: request_url,
      type: 'POST',
      data: {"product_id":$product_id},
      dataType: 'json',
      headers: {
          'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      }
    })
    .done(()=>{
        setTimeout(() => {
          fav_icon.inert = false;
        }, 700); // 0.7秒後にボタンを再度有効化
        
    })
  });
});

fav_icon.addEventListener("click",fav_change,false);