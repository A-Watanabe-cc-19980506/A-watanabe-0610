const button = document.getElementById('detail_submit');

button.addEventListener('mouseover',()=>{
  button.classList.remove("button_color_change_after"),
  button.classList.add("button_color_change_before")
});

button.addEventListener('mouseleave',()=>{
  button.classList.remove("button_color_change_before"),
  button.classList.add("button_color_change_after")
});

button.addEventListener('click', ()=>{
  if (!isLoggedIn) {
    alert('購入するにはログインが必要です。');
    return;
  }
});