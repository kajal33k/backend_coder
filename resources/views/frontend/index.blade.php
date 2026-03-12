@extends('component.main')
@section('content')

<style>

body{
font-family:'Unbounded', sans-serif;
cursor:none;
}

/* CUSTOM CURSOR */
.cursor{
width:20px;
height:20px;
border:2px solid orange;
border-radius:50%;
position:fixed;
pointer-events:none;
transform:translate(-50%,-50%);
transition:transform .15s ease;
z-index:9999;
}

.cursor-dot{
width:6px;
height:6px;
background:orange;
border-radius:50%;
position:fixed;
pointer-events:none;
transform:translate(-50%,-50%);
z-index:9999;
}

/* BUTTON HOVER */
.hero-btn{
transition:all .3s ease;
}

.hero-btn:hover{
transform:translateY(-4px) scale(1.05);
box-shadow:0 10px 30px rgba(0,0,0,0.2);
}

/* TITLE HOVER */
.hero-title span{
transition:all .4s ease;
}

.hero-title:hover span{
letter-spacing:4px;
}

/* FLOATING CARD */
.show-card{
animation:float 6s ease-in-out infinite;
transition:all .4s ease;
}

.show-card:hover{
transform:scale(1.05);
box-shadow:0 20px 40px rgba(0,0,0,0.4);
}

@keyframes float{
0%,100%{transform:translateY(0)}
50%{transform:translateY(-15px)}
}

/* Hide default cursor */
body{
cursor:none;
}

/* Main cursor ring */
.cursor{
width:30px;
height:30px;
border:2px solid #ff7a00;
border-radius:50%;
position:fixed;
pointer-events:none;
transform:translate(-50%,-50%);
transition:transform .15s ease, background .3s ease;
z-index:9999;
}

/* inner dot */
.cursor-dot{
width:8px;
height:8px;
background:#ff7a00;
border-radius:50%;
position:fixed;
pointer-events:none;
transform:translate(-50%,-50%);
z-index:9999;
}

/* hover effect */
.cursor.hover{
transform:translate(-50%,-50%) scale(2);
background:rgba(255,122,0,0.15);
}
</style>





<!-- HERO SECTION -->
<section class="relative h-screen flex items-center overflow-hidden">

<!-- Background Image -->
<!-- <img
src="https://images.pexels.com/photos/531643/pexels-photo-531643.jpeg"
class="hero-bg absolute w-full h-full object-cover"
> -->
<video 
autoplay 
muted 
loop 
playsinline
class="hero-bg absolute w-full h-full object-cover"
>
    <source src="{{ asset('assets\video\138962-770800093_medium.mp4') }}" type="video/mp4">
</video>

<!-- Overlay -->
<div class="absolute inset-0 bg-black/20"></div>



<!-- CONTENT -->
<div class="relative max-w-7xl mx-auto px-10 w-full">

<p data-aos="fade-left" data-aos-duration="800"
class="text-gray-900 text-sm mb-6">
Connect, scale and perform.
</p>


<h1 data-aos="fade-right" data-aos-delay="300"
class="hero-title text-6xl md:text-8xl font-bold leading-tight">

<span class="text-orange-500">Create</span>
<span class="text-white"> | Design. Code. Innovate.</span>

</h1>


<p data-aos="fade-in" data-aos-delay="500"
class="mt-6 text-gray-900 max-w-md">
Leading brands.  
We create stories people remember.
</p>


<div data-aos="fade-pop" data-aos-delay="800"
class="mt-10 flex gap-6">

<button class="hero-btn bg-orange-500 px-8 py-3 rounded-lg hover:bg-orange-600 transition ">
SEE WORK →
</button>

<button class="hero-btn bg-white text-black px-8 py-3 rounded-lg hover:bg-gray-200 transition">
LET'S CHAT →
</button>

</div>

</div>

</section>


<!-- FEATURE SECTION -->
<div class="relative">

<!-- card 1 -->

  <div class="sticky top-0 h-screen flex flex-col items-center justify-center bg-gradient-to-b from-green-50 to-blue-50">
  
<section class="bg-gray-100 py-20 px-44">

<div class="max-w-auto mx-auto ">

<!-- Top header -->
<div class="flex justify-between items-center mb-10">

<div class="flex items-center gap-4 text-gray-500 text-sm tracking-widest uppercase">

<span>Foundation</span>

<div class="w-6 h-[2px] bg-orange-500"></div>

</div>

<div class="text-gray-400 text-2xl font-light">
/01
</div>

</div>


<!-- Title -->
<h2 class="text-5xl font-bold text-gray-900 mb-14">
Brand Identity
</h2>


<!-- Content -->
<div class="grid md:grid-cols-2 gap-16 items-start">

<!-- Left -->
<div>

<img
src="https://images.unsplash.com/photo-1603791440384-56cd371ee9a7"
class="rounded-xl shadow-lg mb-6"
>

<p class="text-gray-600 leading-relaxed max-w-md">
The foundation of every project — how your brand looks,
feels, and communicates.
</p>

</div>


<!-- Right -->
<div class="space-y-6">

<div class="flex items-start gap-4">

<span class="text-orange-500 text-xl font-bold">+</span>

<p class="text-gray-600">
Positioning and messaging frameworks
</p>

</div>

<div class="flex items-start gap-4">

<span class="text-orange-500 text-xl font-bold">+</span>

<p class="text-gray-600">
Visual identity systems
</p>

</div>

<div class="flex items-start gap-4">

<span class="text-orange-500 text-xl font-bold">+</span>

<p class="text-gray-600">
Brand guidelines for consistent use
</p>

</div>

<div class="flex items-start gap-4">

<span class="text-orange-500 text-xl font-bold">+</span>

<p class="text-gray-600">
Digital-first brand systems
</p>

</div>

<div class="flex items-start gap-4">

<span class="text-orange-500 text-xl font-bold">+</span>

<p class="text-gray-600">
Branded assets across campaigns and touchpoints
</p>

</div>

</div>

</div>

</div>

</section>


  </div>


<!-- card 2 -->

  <div class="sticky top-0 h-screen flex flex-col items-center justify-center bg-gradient-to-b from-green-50 to-blue-50">
  
<section class="bg-gray-100 py-20 px-44">

<div class="max-w-auto mx-auto ">

<!-- Top header -->
<div class="flex justify-between items-center mb-10">

<div class="flex items-center gap-4 text-gray-500 text-sm tracking-widest uppercase">

<span>Growth</span>

<div class="w-6 h-[2px] bg-orange-500"></div>

</div>

<div class="text-gray-400 text-2xl font-light">
/02
</div>

</div>


<!-- Title -->
<h2 class="text-5xl font-bold text-gray-900 mb-14">
Strategy & Positioning
</h2>


<!-- Content -->
<div class="grid md:grid-cols-2 gap-16 items-start">

<!-- Left -->
<div>

<img
src="https://framerusercontent.com/images/BazpDHjvKRsEV7ONWT70UHNv45Q.jpg?width=500&height=333"
class="rounded-xl shadow-lg mb-6"
>

<p class="text-gray-600 leading-relaxed max-w-md">
The foundation of every project — how your brand looks,
feels, and communicates.
</p>

</div>


<!-- Right -->
<div class="space-y-6">

<div class="flex items-start gap-4">

<span class="text-orange-500 text-xl font-bold">+</span>

<p class="text-gray-600">
Positioning and messaging frameworks
</p>

</div>

<div class="flex items-start gap-4">

<span class="text-orange-500 text-xl font-bold">+</span>

<p class="text-gray-600">
Visual identity systems
</p>

</div>

<div class="flex items-start gap-4">

<span class="text-orange-500 text-xl font-bold">+</span>

<p class="text-gray-600">
Brand guidelines for consistent use
</p>

</div>

<div class="flex items-start gap-4">

<span class="text-orange-500 text-xl font-bold">+</span>

<p class="text-gray-600">
Digital-first brand systems
</p>

</div>

<div class="flex items-start gap-4">

<span class="text-orange-500 text-xl font-bold">+</span>

<p class="text-gray-600">
Branded assets across campaigns and touchpoints
</p>

</div>

</div>

</div>

</div>

</section>


  </div>




  <div class="sticky top-0 h-screen flex flex-col items-center justify-center bg-gradient-to-b from-green-50 to-blue-50">
  
<section class="bg-gray-100 py-20 px-44">

<div class="max-w-auto mx-auto ">

<!-- Top header -->
<div class="flex justify-between items-center mb-10">

<div class="flex items-center gap-4 text-gray-500 text-sm tracking-widest uppercase">

<span>Creative</span>

<div class="w-6 h-[2px] bg-orange-500"></div>

</div>

<div class="text-gray-400 text-2xl font-light">
/03
</div>

</div>


<!-- Title -->
<h2 class="text-5xl font-bold text-gray-900 mb-14">
Content Creation
</h2>


<!-- Content -->
<div class="grid md:grid-cols-2 gap-16 items-start">

<!-- Left -->
<div>

<img
src="https://framerusercontent.com/images/7qlMw5IvdnDP6ZRxhWmzt6RjWs.jpg?width=500&height=516%20500w"
class="rounded-xl shadow-lg mb-6"
>

<p class="text-gray-600 leading-relaxed max-w-md">
The foundation of every project — how your brand looks,
feels, and communicates.
</p>

</div>


<!-- Right -->
<div class="space-y-6">

<div class="flex items-start gap-4">

<span class="text-orange-500 text-xl font-bold">+</span>

<p class="text-gray-600">
Positioning and messaging frameworks
</p>

</div>

<div class="flex items-start gap-4">

<span class="text-orange-500 text-xl font-bold">+</span>

<p class="text-gray-600">
Visual identity systems
</p>

</div>

<div class="flex items-start gap-4">

<span class="text-orange-500 text-xl font-bold">+</span>

<p class="text-gray-600">
Brand guidelines for consistent use
</p>

</div>

<div class="flex items-start gap-4">

<span class="text-orange-500 text-xl font-bold">+</span>

<p class="text-gray-600">
Digital-first brand systems
</p>

</div>

<div class="flex items-start gap-4">

<span class="text-orange-500 text-xl font-bold">+</span>

<p class="text-gray-600">
Branded assets across campaigns and touchpoints
</p>

</div>

</div>

</div>

</div>

</section>


  </div>

  <div class="sticky top-0 h-screen flex flex-col items-center justify-center bg-gradient-to-b from-green-50 to-blue-50">
  
<section class="bg-gray-100 py-20 px-44">

<div class="max-w-auto mx-auto ">

<!-- Top header -->
<div class="flex justify-between items-center mb-10">

<div class="flex items-center gap-4 text-gray-500 text-sm tracking-widest uppercase">

<span>Innovative</span>

<div class="w-6 h-[2px] bg-orange-500"></div>

</div>

<div class="text-gray-400 text-2xl font-light">
/04
</div>

</div>


<!-- Title -->
<h2 class="text-5xl font-bold text-gray-900 mb-14">
+ More Services
</h2>


<!-- Content -->
<div class="grid md:grid-cols-2 gap-16 items-start">

<!-- Left -->
<div>

<img
src="https://framerusercontent.com/images/Bj84uHa4fa4QYqi4Q5xWUiIOME.jpg?width=500&height=377"
class="rounded-xl shadow-lg mb-6"
>

<p class="text-gray-600 leading-relaxed max-w-md">
The foundation of every project — how your brand looks,
feels, and communicates.
</p>

</div>


<!-- Right -->
<div class="space-y-6">

<div class="flex items-start gap-4">

<span class="text-orange-500 text-xl font-bold">+</span>

<p class="text-gray-600">
Positioning and messaging frameworks
</p>

</div>

<div class="flex items-start gap-4">

<span class="text-orange-500 text-xl font-bold">+</span>

<p class="text-gray-600">
Visual identity systems
</p>

</div>

<div class="flex items-start gap-4">

<span class="text-orange-500 text-xl font-bold">+</span>

<p class="text-gray-600">
Brand guidelines for consistent use
</p>

</div>

<div class="flex items-start gap-4">

<span class="text-orange-500 text-xl font-bold">+</span>

<p class="text-gray-600">
Digital-first brand systems
</p>

</div>

<div class="flex items-start gap-4">

<span class="text-orange-500 text-xl font-bold">+</span>

<p class="text-gray-600">
Branded assets across campaigns and touchpoints
</p>

</div>

</div>

</div>

</div>

</section>


  </div>

</div>












<script>

/* INIT AOS */
AOS.init({
duration:1000,
once:true,
offset:120
})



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

</script>

@endsection