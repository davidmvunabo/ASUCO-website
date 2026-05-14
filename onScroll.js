const elements = document.querySelectorAll('.element');
const revealElements=()=>{
    elements.forEach(element =>{
        const elementTop= element.getBoundingClientRect().top;
        const windowHeight=window.innerHeight;

        if (elementTop<windowHeight) {
            element.style.opacity=1;
            element.style.transform='translateY(0)';
            element.style.transition='1s';
        }
    })
};
window.addEventListener('scroll',revealElements);
revealElements();