//お気に入り機能
$(function ()
{
    //お気に入りボタン二重処理対策用フラッグ
    var canAjax = true; 

    //お気に入りボタン押下時以下実行
    $('.material-symbols-outlined').on('click', function ()
    {
        product_id = $(this).attr("data-product-id");
        favorite_status = $(this).attr("data-favorite-status");
        $click_favorite = $(this);
        
        if (favorite_status == 0)
            {
                //クリックしたタグのステータスを変更(お気に入り登録済にする)
                $click_favorite.attr("data-favorite-status", "1");
                //クリックしたタグにクラスを付与(ハートマークを赤色に変える)
                $click_favorite.addClass("fav_on");
            }
        if (favorite_status == 1)
            {
                //クリックしたタグのステータスを変更(お気に入り未登録にする)
                $click_favorite.attr("data-favorite-status", "0");
                //クリックしたタグからクラスを削除(ハートマークを黒色に変える)
                $click_favorite.removeClass("fav_on");
            }

        if(canAjax){
            canAjax = false;
            ajax();
        } else{
            return;
        }

        //非同期処理
        function ajax(){
            $.ajax
            ({
            headers: {
                'X-CSRF-TOKEN': $("[name='csrf-token']").attr('content')
            },
            url: '/product/detail/favorite',
            type: 'POST',
            data: {'product_id': product_id, 'favorite_status': favorite_status}, 
            })
            .fail(function (data) //正常に処理が完了しなかった場合
            {})
            .always(function (data){ //実行の成否にかかわらず実行
                canAjax = true;
            });
        }        
    }
    );

    //購入に進むボタン押下時以下実行
    $('.buy_btn').on('click', function (){
        
        $auth = $(this).attr("data-auth");

        if(!$auth){
            alert('購入するにはログインが必要です。');
        }
    });
}
);
