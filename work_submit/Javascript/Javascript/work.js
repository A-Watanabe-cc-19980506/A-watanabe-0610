const button = document.querySelectorAll(".strawberry_circle");
button.item(0).addEventListener('click',toggleDisplay);
function toggleDisplay() {
  const photo = document.querySelectorAll(".starawberry_photo")
  photo.item(0).classList.add('see')
  const change_photo = document.querySelectorAll(".grape_photo,.orange_photo")
  change_photo.item(0).classList.remove('see')
}


const button2 = document.querySelectorAll(".grape_circle");
button2.item(0).addEventListener('click',toggleDisplay_grape);
function toggleDisplay_grape() {
  const photo = document.querySelectorAll(".grape_photo")
  photo.item(0).classList.add('see')
  const change_photo = document.querySelectorAll(".starawberry_photo,.orange_photo")
  change_photo.item(0).classList.remove('see')
  console.log(change_photo);
}

const button3 = document.querySelectorAll(".orange_circle");
button3.item(0).addEventListener('click',toggleDisplay_orange);
function toggleDisplay_orange() {
  const photo = document.querySelectorAll(".orange_photo")
  photo.item(0).classList.add('see')
  const change_photo = document.querySelectorAll(".starawberry_photo,.grape_photo")
  change_photo.item(0).classList.remove('see')
}

