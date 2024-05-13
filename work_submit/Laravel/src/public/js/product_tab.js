const listButton = document.getElementById("list");
const favoriteButton = document.getElementById("favorite");
const categoryButton = document.getElementById("category");
const listTab = document.getElementById("listTab");
const favoriteTab = document.getElementById("favoriteTab");
const categoryTab = document.getElementById("categoryTab");

// タブを切り替える関数
const switchTab = (selectedTab) => {
// すべてのタブを非表示にする
const allTabs = [listTab, favoriteTab, categoryTab];
allTabs.forEach((tab) => {
    tab.style.display = 'none';
});
// 選択されたタブを表示する
selectedTab.style.display = 'block';
};

// 初期状態で一覧タブが選択されているようにする
switchTab(listTab);

// ボタンがクリックされたときの処理を設定する
listButton.addEventListener("click", () => {
switchTab(listTab);
});

favoriteButton.addEventListener("click", () => {
switchTab(favoriteTab);
});

categoryButton.addEventListener("click", () => {
switchTab(categoryTab);
});