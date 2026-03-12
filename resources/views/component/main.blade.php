<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Backend Coders</title>
     <!-- {{-- @vite('resources/css/app.css') --}} -->
      <!-- Unbounded Font -->
<link href="https://fonts.googleapis.com/css2?family=Unbounded:wght@200;400;600;800&display=swap" rel="stylesheet">
<!-- main css -->

     <script src="https://cdn.tailwindcss.com"></script>

     {{-- animatin  --}}
     <link href="https://unpkg.com/aos@2.3.4/dist/aos.css" rel="stylesheet">
</head>
<body>
    @include('component.header')

    <div>
            @yield('content')
   <div class="cursor"></div>
<div class="cursor-dot"></div>
    </div>

    @include('component.footer')
<script>
  document.addEventListener("DOMContentLoaded", () => {

const cursor = document.querySelector(".cursor");
const cursorDot = document.querySelector(".cursor-dot");

window.addEventListener("mousemove", (e) => {

cursor.style.left = e.clientX + "px";
cursor.style.top = e.clientY + "px";

cursorDot.style.left = e.clientX + "px";
cursorDot.style.top = e.clientY + "px";

});


/* Hover animation */

document.querySelectorAll("a, button").forEach(el => {

el.addEventListener("mouseenter", () => {
cursor.classList.add("hover");
});

el.addEventListener("mouseleave", () => {
cursor.classList.remove("hover");
});

});

});
</script>

<script src="https://unpkg.com/aos@2.3.4/dist/aos.js"></script>
<script>
  AOS.init({
    duration: 1000,
    once: true,
    easing: "ease-in-out"
  });
</script>
</body>
</html>