const listButton = document.getElementById("list");
const favoriteButton = document.getElementById("favorite");
const categoryButton = document.getElementById("category");
const listTab = document.getElementById("listTab");
const favoriteTab = document.getElementById("favoriteTab");
const categoryTab = document.getElementById("categoryTab");

const switchTab = (selectedTab) => {
    const allTabs = [listTab, favoriteTab, categoryTab];
    allTabs.forEach((tab) => {
        tab.style.display = 'none';
    });
    selectedTab.style.display = 'block';
};

switchTab(listTab);

listButton.addEventListener("click", () => {
    switchTab(listTab);
});

favoriteButton.addEventListener("click", () => {
    switchTab(favoriteTab);
});

categoryButton.addEventListener("click", () => {
    switchTab(categoryTab);
});
