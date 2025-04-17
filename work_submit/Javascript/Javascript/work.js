const button = document.querySelectorAll(".strawberry_circle");
button.item(0).addEventListener('click',toggleDisplay);
function toggleDisplay() {
  const photo = document.querySelectorAll(".starawberry_photo");
  photo.item(0).classList.add('see')
  const change_photo = document.querySelectorAll(".grape_photo,.orange_photo");
  for(let i = 0;i < change_photo.length;i++){
  change_photo.item(0).classList.remove('see')}
}

const button2 = document.querySelectorAll(".grape_circle");
button2.item(0).addEventListener('click',toggleDisplay_grape);
function toggleDisplay_grape() {
  const photo = document.querySelectorAll(".grape_photo");
  photo.item(0).classList.add('see')
  const change_photo = document.querySelectorAll(".starawberry_photo,.orange_photo");
  for(let i = 0;i < change_photo.length;i++){
  change_photo.item(i).classList.remove('see')}
}

const button3 = document.querySelectorAll(".orange_circle");
button3.item(0).addEventListener('click',toggleDisplay_orange);
function toggleDisplay_orange() {
  const photo = document.querySelectorAll(".orange_photo")
  photo.item(0).classList.add('see')
  const change_photo = document.querySelectorAll(".starawberry_photo,.grape_photo")
  for(let i = 0;i < change_photo.length;i++){
  change_photo.item(i).classList.remove('see')}
}



  window.addEventListener('onload', function(){
    const circle_opacity = document.querySelectorAll('.circle');
    for(let i = 0; i < circle_opacity.length; i++){
      circle_opacity.item(i).classList.add('circle_after');
      }
    })

    window.addEventListener('onload',function(){
      const photo_name_opacity = document.querySelectorAll('.photo_in_name');
      for(let i = 0; i < photo_name_opacity.length; i++){
        photo_name_opacity.item(i).classList.add('photo_in_name_after');
        }
      })



window.addEventListener('scroll', function(){
  const explanation = document.querySelectorAll('.contents');
  for(let i = 0; i < explanation.length; i++){
    explanation.item(i).classList.add('show');
    }
  }
)

const hamburger_button = document.querySelectorAll(".nav");
hamburger_button.item(0).addEventListener('click',toggleDisplay_clear_brack);
function toggleDisplay_clear_brack() {
  const back_brack = document.querySelectorAll(".clear_brack")
  for(let i = 0;i < back_brack.length;i++){
  back_brack.item(i).classList.add('clear_brack_after')
  }}

  const before_button = document.querySelectorAll(".clear_brack");
  before_button.item(0).addEventListener('click',toggleDisplay_before_button);
function toggleDisplay_before_button() {
  const back_brack2 = document.querySelectorAll(".clear_brack")
  for(let i = 0;i < back_brack2.length;i++){
  back_brack2.item(i).classList.remove('clear_brack')
  }
}