$(function () {

    $('#fav_icon').on('click', function () {

        const productId = $('#hidden_product_id').data('product-id');

        $.ajax({
            url: '/favorites/' + productId,
            type: 'POST',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
        })
        .done(() => {
            if ($('#fav_icon').css('color') === 'rgb(128, 128, 128)') {
                $('#fav_icon').css('color', 'red');
            } else {
                $('#fav_icon').css('color', 'gray');
            }
        });

    });

    const buyBtn = document.querySelector('.buy_btn a');
    const userId = document.getElementById('hidden_user_id')?.dataset.userId;

    if (buyBtn) {
        buyBtn.addEventListener('click', function (e) {
            if (!userId) {
                e.preventDefault();
                alert('購入するにはログインが必要です。');
            }
        });
    }

    const header = document.querySelector('.top_area');
    const container = document.getElementById("container");

    if (header && container) {
        const elementHeight = header.offsetHeight;
        container.style.height = 'calc(100% - ' + elementHeight + 'px)';
    }

});

