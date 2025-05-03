$(document).ready(function() {
	// お気に入り登録ボタンのdom取得
  let $fav_icon = $('#fav_icon');

  // お気に入り登録ボタンを押した時の処理
  $fav_icon.on('click',function() {
    let $product_id = $('#hidden_product_id').data('product-id');

    //alert ($product_id);

    let request_url = '/api/favorite/store';

    $.ajax({
      url: request_url,
      type: 'POST',
      data: {"product_id":$product_id},
      dataType: 'json',
      headers: {
          'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
      }
    });
  });
});

const fav_icon = document.getElementById('fav_icon');

function fav_change() {
  fav_icon.classList.toggle("active");
};

fav_icon.addEventListener("click",fav_change,false);