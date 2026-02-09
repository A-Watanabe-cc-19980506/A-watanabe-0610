$(function () {

    let isProcessing = false; // 通信中フラグ

    $('.fav_icon').on('click', function () {

         if (isProcessing) {
            return; // 処理中なら何もしない　戻す
        }

        isProcessing = true; // 処理開始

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
            },

            complete: function () {
                isProcessing = false; // 通信終了（ロック解除）
            }
        });
    });
});
