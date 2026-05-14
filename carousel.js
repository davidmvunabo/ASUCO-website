const prevButton= document.querySelector('.prev');
const nextButton= document.querySelector('.next');
const container = document.querySelector('.container');

let scrollAmount= container.offsetWidth/2;
prevButton.addEventListener('click',()=>{
    if(container.scrollLeft>0){
        container.scrollBy(-scrollAmount,0);
    }
});
nextButton.addEventListener('click',()=>{
    if(container.scrollLeft<container.scrollWidth-container.clientWidth){
        container.scrollBy(scrollAmount,0);
    }
});