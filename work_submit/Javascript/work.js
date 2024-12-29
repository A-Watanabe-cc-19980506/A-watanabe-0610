document.addEventListener("scroll", () => {
  const triggerElement = document.querySelector(".main-content__sections");
  const textElements = document.querySelectorAll(".section__text");

  if (!triggerElement) return;

  const triggerPosition = triggerElement.getBoundingClientRect().top;
  const windowHeight = window.innerHeight;

  if (triggerPosition < windowHeight - 100 && triggerPosition > 0) {
    textElements.forEach((element) => {
      element.classList.add("show");
    });
  }
});
