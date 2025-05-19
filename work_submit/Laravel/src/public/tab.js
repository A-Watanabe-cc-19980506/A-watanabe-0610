const tab1 = document.getElementById("list");
const favorite = document.getElementById("favorite_content");
const list = document.getElementById("list_content");
const category = document.getElementById("category_content");


tab1.addEventListener("click",function(){
    favorite.classList.add("favorite_content_n")
    list.classList.remove("list_content_n")
    category.classList.add("category_content_n")
});

const tab2 = document.getElementById("favorite");

tab2.addEventListener("click",function(){
    list.classList.add("list_content_n")
    category.classList.add("category_content_n")
    favorite.classList.remove("favorite_content_n")
});

const tab3 = document.getElementById("category");

tab3.addEventListener("click",function(){
    list.classList.add("list_content_n")
    favorite.classList.add("favorite_content_n")
    category.classList.remove("category_content_n")
});