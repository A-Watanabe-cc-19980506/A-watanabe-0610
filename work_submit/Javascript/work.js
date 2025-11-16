const opacityItems = document.querySelectorAll('.explain_opacity');

function showElements(entries, observer) {
  entries.forEach(entry => {
    if (entry.isIntersecting) {
      entry.target.classList.add('explain_opacity_after');
      observer.unobserve(entry.target);
    }
  });
}

const observer = new IntersectionObserver(showElements);

opacityItems.forEach(el => {
  observer.observe(el);
});
