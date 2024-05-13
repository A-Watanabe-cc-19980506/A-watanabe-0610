$(function () {
  let favorite = $('.favorite-toggle'); // お気に入り切り替えボタンを取得して変数に代入
  let favoriteProductId; // お気に入り対象商品のIDを保持する変数

  favorite.on('click', function () { // お気に入りボタンがクリックされた時の処理を定義
    let $this = $(this); // クリックされた要素を変数に代入
    favoriteProductId = $this.data('product-id'); // クリックされた要素から商品IDを取得

    // AJAXリクエストを送信
    $.ajax({
      headers: { // HTTPヘッダーを設定
        'X-CSRF-TOKEN' : $('meta[name="csrf-token"]').attr('content') // CSRFトークンを取得して設定
      },
      url: '/user/product/detail/favorite', // リクエスト先のURL
      method: 'POST', // POSTメソッドでリクエストを送信
      data: { // サーバーに送信するデータ
        'product_id': favoriteProductId // お気に入り対象商品のIDを送信
      },
    })
    // 通信成功時の処理
    .done(function () {
      $this.toggleClass('preferred'); // お気に入りスタイルを切り替える
    })
    // 通信失敗時の処理
    .fail(function () {
      alert('通信に失敗しました'); // ユーザーに通信失敗を通知
    });
  });
});
