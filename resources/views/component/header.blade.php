


<style>

body{
font-family:'Unbounded', sans-serif;
}

/* overlay */
.menu-overlay{
opacity:0;
visibility:hidden;
transition:all .4s ease;
}

.menu-overlay.open{
opacity:1;
visibility:visible;
}

/* menu items */
.menu-item{
opacity:.4;
transform:translateX(60px);
transition:all .35s ease;
}

/* reveal animation */
.menu-overlay.open .menu-item{
opacity:.7;
transform:translateX(0);
}

/* hover effect */
.menu-item:hover{
background:white;
color:black;
padding-left:20px;
padding-right:20px;
opacity:1;
}

/* stagger animation */
.menu-overlay.open .menu-item:nth-child(1){transition-delay:.08s;}
.menu-overlay.open .menu-item:nth-child(2){transition-delay:.12s;}
.menu-overlay.open .menu-item:nth-child(3){transition-delay:.16s;}
.menu-overlay.open .menu-item:nth-child(4){transition-delay:.2s;}
.menu-overlay.open .menu-item:nth-child(5){transition-delay:.24s;}
.menu-overlay.open .menu-item:nth-child(6){transition-delay:.28s;}
.menu-overlay.open .menu-item:nth-child(7){transition-delay:.32s;}

</style>

<!-- NAVBAR -->
<div class="bg-black flex justify-between items-center px-10 py-6">

<!-- <h1 class="text-orange-500 font-semibold text-xl tracking-wide">
MyBrand
</h1> -->
<div class="flex items-center">
    <img 
        src="{{ asset('assets\images\bc_bg.png') }}" 
        alt="Backend Coders Logo"
        class="h-16 w-auto object-contain"
    >
</div>

<button id="menuBtn"
class="text-white text-lg hover:text-orange-500 transition">
MENU
</button>

</div>


<!-- FULLSCREEN MENU -->
<div id="menuOverlay"
class="menu-overlay fixed inset-0 bg-black flex items-center justify-end pr-24 z-50">


<!-- CLOSE BUTTON -->
<button id="closeBtn"
class="absolute top-8 right-10 text-3xl text-white hover:text-orange-500 transition">
✕
</button>


<ul class="text-right space-y-5">

<li class="menu-item text-5xl font-semibold rounded-md px-4 py-2 cursor-pointer text-white">HOME</li>

<li class="menu-item text-5xl font-semibold rounded-md px-4 py-2 cursor-pointer text-white">ABOUT</li>

<li class="menu-item text-5xl font-semibold rounded-md px-4 py-2 cursor-pointer text-white">BLOGS</li>

<li class="menu-item text-5xl font-semibold rounded-md px-4 py-2 cursor-pointer text-white">PORTFOLIO</li>

<li class="menu-item text-5xl font-semibold rounded-md px-4 py-2 cursor-pointer text-white">CASE STUDIES</li>

<li class="menu-item text-5xl font-semibold rounded-md px-4 py-2 cursor-pointer text-white">DESIGN GALLERY</li>

<li class="menu-item text-5xl font-semibold rounded-md px-4 py-2 cursor-pointer text-white">CONTACT INFO</li>

</ul>

</div>


<script>

const menuBtn = document.getElementById("menuBtn")
const closeBtn = document.getElementById("closeBtn")
const overlay = document.getElementById("menuOverlay")

menuBtn.onclick = () => {
overlay.classList.add("open")
}

closeBtn.onclick = () => {
overlay.classList.remove("open")
}

</script>

