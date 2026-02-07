$(function () {
    $('.fav_icon').on('click', function () {
        const icon = $(this);
        const productId = icon.data('product-id');

        $.ajax({
            url: '/favorite/toggle',
            type: 'POST',
            data: {
                product_id: productId,
                _token: $('meta[name="csrf-token"]').attr('content')
            },
            success: function (res) {
                if (res.status === 'added') {
                    // 登録された → 赤にする
                    icon.addClass('favorited');
                } else if (res.status === 'removed') {
                    // 解除された → 黒に戻す
                    icon.removeClass('favorited');
                }
                console.log('favorite:', res.status);
            },
            error: function (err) {
                console.error(err);
            }
        });
    });
});
