$(function () {
    $(document).on('click', '.fav_icon', function () {
        const productId = $(this).data('product-id');
        const csrf = $('meta[name="csrf-token"]').attr('content');
        const icon = $(this);

        $.ajax({
            url: `/products/${productId}/favorite`,
            method: 'POST',
            data: { _token: csrf },
            success: function (res) {
                if (res.favorited) {
                    icon.text('favorite');
                    icon.addClass('fav_on');
                } else {
                    icon.text('favorite_border');
                    icon.removeClass('fav_on');
                }
            },
            error: function () {
                alert('お気に入り処理に失敗しました');
            }
        });
    });
});