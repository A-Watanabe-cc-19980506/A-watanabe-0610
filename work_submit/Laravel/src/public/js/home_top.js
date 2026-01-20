document.addEventListener('DOMContentLoaded', () => {

  const radios = document.querySelectorAll('input[name="tab_item"]');
  const contents = document.querySelectorAll('#list_content, #favorite_content, #category_content');

  contents.forEach((content, i) => {
    content.style.display = i === 0 ? 'block' : 'none';
  });

  radios.forEach((radio, i) => {
    radio.addEventListener('change', () => {
      contents.forEach((content, j) => {
        content.style.display = i === j ? 'block' : 'none';
      });
    });
  });

});
