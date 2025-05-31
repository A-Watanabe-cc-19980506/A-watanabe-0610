const fav_icon = document.getElementById('fav_icon');

function fav_change() {
  //連続クリック防止の実装
    fav_icon.disabled = true;
  //ボタンを押した時の処理を記載する
    fav_icon.classList.toggle("active");
  //処理が完了したらボタンを活性状態に戻す
    fav_icon.disabled = false;
};

$(document).ready(function() {
	// お気に入り登録ボタンのdom取得
  let $fav_icon = $('#fav_icon');

  // お気に入り登録ボタンを押した時の処理
  $fav_icon.on('click',function() {
    let $product_id = $('#hidden_product_id').data('product-id');
    let request_url = '/api/favorite/store';

    $.ajax({
      url: request_url,
      type: 'POST',
      data: {"product_id":$product_id},
      dataType: 'json',
      headers: {
          'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      }
    })
    .done((res) => { // resの部分にコントローラーから返ってきた値 $users が入る
      fav_change
      });
    })
});