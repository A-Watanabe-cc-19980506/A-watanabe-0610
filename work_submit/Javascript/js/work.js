// ハンバーガーメニュー制御
const drawer = document.getElementById("drawer");
const drawerMenu = document.getElementById("drawer-menu");
const drawerLinks = document.querySelectorAll(".drawer-content li");
const drawerOverlay = document.getElementById("overlay");
drawerMenu.addEventListener("click", () => {
  drawer.classList.add("active");
});
drawerOverlay.addEventListener("click", () => {
  drawer.classList.remove("active");
});
drawerLinks.forEach((link) => {
  link.addEventListener("click", () => {
    drawer.classList.remove("active");
  });
});
drawerOverlay.addEventListener("click", () => {
  drawer.classList.remove("active");
});

const contents = document.querySelectorAll(".content");
const handleScroll = (isFirst) => {
  const scrollY = window.scrollY;
  const windowHeight = window.innerHeight;
  contents.forEach((content) => {
    if (content.dataset.animated) return;
    const contentTop = content.getBoundingClientRect().top;
    const isFirstView = isFirst && scrollY + windowHeight > contentTop;
    const isAchieved = contentTop - 800 <= 0;
    if (isFirstView || isAchieved) {
      const textBoxes = content.querySelectorAll(".text-box");
      textBoxes.forEach((textBox) => {
        textBox.classList.remove("opacity-0");
      });
      content.dataset.animated = "true";

      // すべてのcontent-boxがアニメーション済みかチェック
      if (Array.from(contents).every((content) => content.dataset.animated)) {
        window.removeEventListener("scroll", scrollHandler);
      }
    }
  });
};
const scrollHandler = () => handleScroll(false);
window.addEventListener("scroll", scrollHandler);
handleScroll(true);

// スライダー制御
const sliderButtons = document
  .getElementById("slider-list")
  .querySelectorAll("li");
const sliderContents = document.querySelectorAll(".slider-content");

sliderButtons.forEach((sliderButton) => {
  sliderButton.addEventListener("click", (event) => {
    // ボタンのクラス制御
    sliderButtons.forEach((li) => li.classList.remove("active"));
    event.target.classList.add("active");

    // コンテンツのクラス制御
    const targetName = event.target.getAttribute("name");
    sliderContents.forEach((content) => content.classList.add("hidden"));
    const targetContent = document.querySelector(
      `.slider-content[name="${targetName}"]`
    );
    if (targetContent) {
      targetContent.classList.remove("hidden");
    }
  });
});
