const button = document.querySelectorAll(".strawberry_circle");
button.item(0).addEventListener('click',toggleDisplay);
function toggleDisplay() {
  const photo = document.querySelectorAll(".starawberry_photo");
  photo.item(0).classList.add('see')
  const change_photo = document.querySelectorAll(".grape_photo,.orange_photo");
  for(let i = 0;i < change_photo.length;i++){
    change_photo.item(0).classList.remove('see')
  }
}

const button2 = document.querySelectorAll(".grape_circle");
button2.item(0).addEventListener('click',toggleDisplay_grape);
function toggleDisplay_grape() {
  const photo = document.querySelectorAll(".grape_photo");
  photo.item(0).classList.add('see')
  const change_photo = document.querySelectorAll(".starawberry_photo,.orange_photo");
  for(let i = 0;i < change_photo.length;i++){
    change_photo.item(i).classList.remove('see')
  }
}

const button3 = document.querySelectorAll(".orange_circle");
button3.item(0).addEventListener('click',toggleDisplay_orange);
function toggleDisplay_orange() {
  const photo = document.querySelectorAll(".orange_photo")
  photo.item(0).classList.add('see')
  const change_photo = document.querySelectorAll(".starawberry_photo,.grape_photo")
  for(let i = 0;i < change_photo.length;i++){
    change_photo.item(i).classList.remove('see')
  }
}


/*画面を開けたときに表示される*/
const circle_opacity = document.querySelectorAll('.circle');
for(let i = 0; i < circle_opacity.length; i++){
  circle_opacity.item(i).classList.add('circle_after');
  }
const photo_name_opacity = document.querySelectorAll('.photo_in_name');
for(let i = 0; i < photo_name_opacity.length; i++){
  photo_name_opacity.item(i).classList.add('photo_in_name_after');
  }
  
/*スクロールしたときに文字が浮かび上がる*/
window.addEventListener('scroll', function(){
  const explanation = document.querySelectorAll('.contents');
  for(let i = 0; i < explanation.length; i++){
    explanation.item(i).classList.add('show');
    }
  }
)

/* メニューを押したら白ドロワーが消える*/
const menu_button = document.querySelectorAll(".menu_link_3");
menu_button.item(0).addEventListener('click',remove_menu);
menu_button.item(1).addEventListener('click',remove_menu);
menu_button.item(2).addEventListener('click',remove_menu);
function remove_menu(){
  const rem_menu = document.querySelectorAll("#drawer_input")
  for (let i = 0; i < 2; i++){
    rem_menu.item(i).checked = false
  }
}

