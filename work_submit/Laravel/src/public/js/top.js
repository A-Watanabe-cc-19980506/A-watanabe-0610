document.addEventListener("DOMContentLoaded", () => {
    const tabList = document.getElementsByClassName("tab_label");

    const listContent = document.getElementById("list_content");
    const favoriteContent = document.getElementById("favorite_content");
    const categoryContent = document.getElementById("category_content");

    if (!tabList.length || !listContent || !favoriteContent || !categoryContent) {
        return;
    }

    // 初期表示
    listContent.style.display = "block";
    favoriteContent.style.display = "none";
    categoryContent.style.display = "none";

    tabList[0].addEventListener("click", function () {
        listContent.style.display = "block";
        favoriteContent.style.display = "none";
        categoryContent.style.display = "none";
    });

    tabList[1].addEventListener("click", function () {
        listContent.style.display = "none";
        favoriteContent.style.display = "block";
        categoryContent.style.display = "none";
    });

    tabList[2].addEventListener("click", function () {
        listContent.style.display = "none";
        favoriteContent.style.display = "none";
        categoryContent.style.display = "block";
    });
});