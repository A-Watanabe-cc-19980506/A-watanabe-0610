$(function () {

    const userId = $('#hidden_user_id').data('userId');
    if (!userId) return;

    const productId = $('#hidden_product_id').data('productId');
    const favIcon = document.getElementById('fav_icon');

    if (!productId || !favIcon) return;

    $('#fav_icon').on('click', function () {

        const isFav = favIcon.classList.contains('fav_on');

        $.ajax({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            url: `/favorites/${productId}`,
            type: isFav ? 'DELETE' : 'POST'
        })
        .done(function () {
            if (isFav) {
                favIcon.classList.remove('fav_on'); // 解除
            } else {
                favIcon.classList.add('fav_on');    // 登録
            }
        })

    });

});