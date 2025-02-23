const favBtn = document.getElementById("icon_heart");
const url = favBtn.dataset.url;

favBtn.addEventListener("click", () => {
    const productId = favBtn.dataset.productId; // 商品IDを取得

    // サーバーにリクエストを送信
    fetch(url, {
        method: "POST",
        body: JSON.stringify({ product_id: productId }), // JSON形式でデータを送信
        headers: {
            "Content-Type": "application/json",
            "X-CSRF-TOKEN": document
                .querySelector('meta[name="csrf-token"]')
                .getAttribute("content"),
        },
    })
        .then((response) => response.json())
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
