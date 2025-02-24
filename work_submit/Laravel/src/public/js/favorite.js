const favBtn = document.getElementById("icon_heart");
// 追加と削除のURLを別々に取得
const addUrl = favBtn.dataset.addUrl;
const removeUrl = favBtn.dataset.removeUrl;
const productId = favBtn.dataset.productId;

favBtn.addEventListener("click", () => {
    // ボタンの状態に応じて、適切なURLとHTTPメソッドを選択
    const isFavorite = favBtn.classList.contains("active");
    const url = isFavorite ? removeUrl : addUrl;
    const method = isFavorite ? "DELETE" : "POST";

    // サーバーにリクエストを送信
    fetch(url, {
        method: method,
        // POSTの場合のみbodyにデータを含める
        body:
            method === "POST"
                ? JSON.stringify({ product_id: productId })
                : null,
        // JSON形式でデータを送信
        headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": document
                .querySelector('meta[name="csrf-token"]')
                .getAttribute("content"),
        },
    })
        .then((response) => {
            // レスポンスのステータスコードをチェック
            if (!response.ok) {
                throw new Error("Network response was not ok");
            }
            return response.json();
        })
        .then((data) => {
            if (data.status === "added") {
                console.log("お気に入りに追加しました");
                favBtn.classList.add("active"); // お気に入りに追加された場合、ハートアイコンをアクティブにする
            } else if (data.status === "removed") {
                console.log("お気に入りを解除しました");
                favBtn.classList.remove("active"); // お気に入りが解除された場合、ハートアイコンを非アクティブにする
            } else {
                throw new Error("不明なステータス");
            }
        })
        .catch((error) => {
            console.error("エラーが発生しました:", error);
            // リクエストが失敗した場合、元の状態に戻す
            favBtn.classList.toggle("active");
        });
});
