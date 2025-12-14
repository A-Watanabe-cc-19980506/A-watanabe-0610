
$(function () {
    const favIcon = $('.fav_icon');
    const userId = $('#hidden_user_id').data('user-id');
    const csrfToken = $('meta[name="csrf-token"]').attr('content');

    if (favIcon.length && userId) {
        favIcon.on('click', function () {
            const icon = $(this); 
            const isFav = icon.hasClass('fav_on');
            const productId = icon.data('product-id');

            icon.toggleClass('fav_on');

            icon[0].offsetHeight; 

            $.ajax({
                headers: { 'X-CSRF-TOKEN': csrfToken },
                type: isFav ? 'DELETE' : 'POST',
                url: '/products/favorites/' + productId,
                dataType: 'json',
            })
            .done(function (res) {   
                const nowFav = !isFav;
                if (nowFav) icon.addClass('fav_on');
                else icon.removeClass('fav_on');
            })
            .fail(function (err) {
                console.error('お気に入り更新失敗:', err);
                if (isFav) icon.addClass('fav_on');
                else icon.removeClass('fav_on');
            });
        });
    }
}); 