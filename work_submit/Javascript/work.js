const buttons = document.querySelectorAll('.select_button');
const slides = document.querySelectorAll('.slider_div');

buttons.forEach((button, index) => {
  button.addEventListener('click', () => {
    slides.forEach(slide => {
      slide.classList.add('slider_div_hide');
    });
    slides[index].classList.remove('slider_div_hide');
  });
});

window.addEventListener('DOMContentLoaded', () => {
  const titleBgs = document.querySelectorAll('.title_bg');
  const titles = document.querySelectorAll('.circle_title');

  setTimeout(() => {
    titleBgs.forEach((el, i) => {
      el.classList.add(`title_bg_color${i + 1}`);
    });

    titles.forEach((el, i) => {
      el.classList.add(`circle_title_after${i + 1}`);
    });
  }, 10);
});

const articleParagraphs = document.querySelectorAll('.article_p');

window.addEventListener('scroll', () => {
  
    const windowHeight = window.innerHeight;
    const firstP = articleParagraphs[0];
    const rect = firstP.getBoundingClientRect();

  if (rect.top < windowHeight - 100) {
    articleParagraphs.forEach(p => {
      p.classList.add('article_p_after');
    });
  }
});

document.addEventListener('DOMContentLoaded',()=>{

    const navInput = document.getElementById('nav_input');
    const links = document.querySelectorAll('.nav_content a');

    links.forEach(link=>{
        link.addEventListener('click',() => {
            navInput.checked = false;
        });
    });
});