// クリックイベント
// クリックしたい要素
const list = document.getElementById("list");
const favorite = document.getElementById("favorite");
const category = document.getElementById("category");

// displayを反映させたい要素
const tabList = document.getElementById("content_list");
const tabFavorite = document.getElementById("content_favorite");
const tabCategory = document.getElementById("content_category");

// クリックしたらクリックした要素以外をdisplay:none;にする
list.addEventListener("click", () => {
    tabList.style.display = "block";
    tabFavorite.style.display = "none";
    tabCategory.style.display = "none";
});

favorite.addEventListener("click", () => {
    tabList.style.display = "none";
    tabFavorite.style.display = "block";
    tabCategory.style.display = "none";
});

category.addEventListener("click", () => {
    tabList.style.display = "none";
    tabFavorite.style.display = "none";
    tabCategory.style.display = "block";
});
