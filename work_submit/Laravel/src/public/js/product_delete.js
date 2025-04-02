const buttons = document.querySelectorAll('.product_delete');
  
buttons.forEach((button)=>{
  button.addEventListener('click', (e) => {
    const result = confirm('削除しますか');
    if(!result){
      e.preventDefault();
    }
  });
});