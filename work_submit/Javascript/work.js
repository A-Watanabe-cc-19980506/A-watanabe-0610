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

const orangeButton = document.querySelector(
  ".fruit-gallery-section__button--1"
);
orangeButton.addEventListener("click", () => {
  const galleryContents = document.querySelectorAll(".gallery__item");

  galleryContents.forEach((content) => {
    content.classList.remove("active");
  });

  const targetContent = document.querySelector(".gallery__item--orange");
  if (targetContent) {
    targetContent.classList.add("active");
  }
});

const grapeButton = document.querySelector(".fruit-gallery-section__button--2");
grapeButton.addEventListener("click", () => {
  const galleryContents = document.querySelectorAll(".gallery__item");

  galleryContents.forEach((content) => {
    content.classList.remove("active");
  });

  const targetContent = document.querySelector(".gallery__item--grape");
  if (targetContent) {
    targetContent.classList.add("active");
  }
});

const strawberryButton = document.querySelector(
  ".fruit-gallery-section__button--3"
);
strawberryButton.addEventListener("click", () => {
  const galleryContents = document.querySelectorAll(".gallery__item");

  galleryContents.forEach((content) => {
    content.classList.remove("active");
  });

  const targetContent = document.querySelector(".gallery__item--strawberry");
  if (targetContent) {
    targetContent.classList.add("active");
  }
});

document.addEventListener("DOMContentLoaded", () => {
  const menuLinks = document.querySelectorAll(".nav-drawer__link");
  const checkbox = document.getElementById("nav-drawer__input");

  menuLinks.forEach((link) => {
    link.addEventListener("click", () => {
      checkbox.checked = false;
    });
  });
});
