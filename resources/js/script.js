

/* SCROLL REVEAL */
const heroText = document.querySelectorAll('.hero-text')

const reveal = () => {
heroText.forEach(el=>{
const top = el.getBoundingClientRect().top
if(top < window.innerHeight - 100){
el.classList.add('active')
}
})
}

window.addEventListener('scroll',reveal)
window.addEventListener('load',reveal)



/* PARALLAX BACKGROUND */
window.addEventListener('scroll',()=>{
const scroll = window.scrollY
document.querySelector('.hero-bg').style.transform = `translateY(${scroll*0.3}px)`
})



/* CUSTOM CURSOR */
const cursor = document.querySelector(".cursor")
const cursorDot = document.querySelector(".cursor-dot")

document.addEventListener("mousemove",(e)=>{
cursor.style.left = e.clientX+"px"
cursor.style.top = e.clientY+"px"

cursorDot.style.left = e.clientX+"px"
cursorDot.style.top = e.clientY+"px"
})



/* CURSOR HOVER SCALE */
const hoverElements = document.querySelectorAll("button,a")

hoverElements.forEach(el=>{
el.addEventListener("mouseenter",()=>{
cursor.style.transform="translate(-50%,-50%) scale(2)"
})

el.addEventListener("mouseleave",()=>{
cursor.style.transform="translate(-50%,-50%) scale(1)"
})
})

