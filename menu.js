var small_menu= document.querySelector('.toogle_menu');
var menu= document.querySelector('.navbar');

small_menu.onclick = function () {
    small_menu.classList.toggle('active');
    menu.classList.toggle('responsive');
}