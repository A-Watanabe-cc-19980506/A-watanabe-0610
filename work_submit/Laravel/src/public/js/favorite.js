$(function () {
  let favorite = $('.favorite-toggle'); 
  let favoriteProductId;

  favorite.on('click', function () {
    let $this = $(this);
    favoriteProductId = $this.data('product-id');

    $.ajax({
      headers: {
        'X-CSRF-TOKEN' : $('meta[name="csrf-token"]').attr('content')
      },
      url: '/user/product/detail/favorite',
      method: 'POST',
      data: {
        'product_id': favoriteProductId
      },
    })

    .done(function () {
      $this.toggleClass('favorited');
    })

    .fail(function () {
      alert('通信に失敗しました');
    });
  });
});
