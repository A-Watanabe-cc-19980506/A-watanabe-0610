document.addEventListener("DOMContentLoaded",() =>{
    const content = document.querySelectorAll('#list_content,#favorite_content,#category_content');
    const radios = document.getElementsByName("tab_item");

    content.forEach((content,index)=>{
        content.style.display = index === 0 ? 'block' : 'none';
    });

    radios.forEach((radio,index) => {
        radio.addEventListener('click',() => {
            content.forEach((content,i) =>{
                content.style.display = index === i ? 'block' : 'none';
            });
        });
    });
});