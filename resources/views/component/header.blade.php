<!-- TOP BAR -->
<div class="bg-black text-offwhite text-sm">
    <div class="max-w-7xl mx-auto px-6 py-2 flex justify-between items-center">
        <div class="flex items-center space-x-6">
            <span class="text-gray-300">📞 +91 914 0092 133</span>
            <span class="text-gray-300 hidden sm:block">✉ info@backendcodersindia.com</span>
        </div>
        <div class="hidden md:flex space-x-4 text-gray-400">
           <div class="flex gap-4">
    
    <!-- Facebook -->
  <a href="#" 
       class="w-8 h-8 flex items-center justify-center rounded-full 
              bg-[#FF6A00] text-[#F8F5F0] 
              transition-all duration-300 
              hover:bg-black hover:-translate-y-1 hover:shadow-lg">
         <svg xmlns="http://www.w3.org/2000/svg" 
         viewBox="0 0 24 24" 
         fill="currentColor" 
         class="w-6 h-6">
        <path d="M13 3h4V0h-4c-3.3 0-5 2-5 5v3H5v4h3v12h4V12h4l1-4h-5V5c0-1 .5-2 2-2z"/>
    </svg>
    </a>

 
    <!-- Twitter / X -->
    <a href="#" 
       class="w-8 h-8 flex items-center justify-center rounded-full 
              bg-[#FF6A00] text-[#F8F5F0] 
              transition-all duration-300 
              hover:bg-black hover:-translate-y-1 hover:shadow-lg">
        <svg xmlns="http://www.w3.org/2000/svg" 
             viewBox="0 0 24 24" 
             fill="currentColor" 
             class="w-5 h-5">
            <path d="M18.244 2H21l-6.5 7.4L22 22h-6.8l-4.9-6.4L4.8 
            22H2l7-8L2 2h6.9l4.4 5.8L18.244 2z"/>
        </svg>
    </a>

    <!-- LinkedIn -->
    <a href="#" 
       class="w-8 h-8 flex items-center justify-center rounded-full 
              bg-[#FF6A00] text-[#F8F5F0] 
              transition-all duration-300 
              hover:bg-black hover:-translate-y-1 hover:shadow-lg">
        <svg xmlns="http://www.w3.org/2000/svg" 
             viewBox="0 0 24 24" 
             fill="currentColor" 
             class="w-5 h-5">
            <path d="M4.98 3.5C4.98 5 3.87 6 2.5 6S0 
            5 0 3.5 1.12 1 2.5 1 4.98 2 4.98 3.5zM.5 
            8h4V24h-4V8zm7.5 0h3.8v2.2h.05c.53-1 
            1.8-2.2 3.7-2.2 4 0 4.7 2.6 4.7 6v10H16v-8.9
            c0-2.1-.03-4.9-3-4.9s-3.5 2.3-3.5 
            4.7V24H5.5V8z"/>
        </svg>
    </a>

</div>
        </div>
    </div>
</div>

<!-- NAVBAR -->
<header class="bg-black/60 backdrop-blur-md 
            border-b border-white/10 
            text-[#F8F5F0] text-sm">
    <div class="max-w-7xl mx-auto px-6">
        <div class="flex justify-between items-center h-20">

            <!-- LOGO -->
            <div class="text-2xl font-bold tracking-wide text-white">
                <span class="text-orange-500">
                    <img src="{{asset('assets/images/bc_bg.png')}}" alt="" class="h-18 w-32">
                </span>
            </div>

            <!-- DESKTOP MENU -->
            <nav class="hidden lg:flex items-center space-x-10 text-white font-medium">
                <a href="#" class="relative group">
                    Home
                    <span class="absolute left-0 -bottom-1 w-0 h-0.5 bg-orange-500 transition-all duration-300 group-hover:w-full"></span>
                </a>
                <a href="#" class="relative group">
                    About
                    <span class="absolute left-0 -bottom-1 w-0 h-0.5 bg-orange-500 transition-all duration-300 group-hover:w-full"></span>
                </a>
                <a href="#" class="relative group">
                    Services
                    <span class="absolute left-0 -bottom-1 w-0 h-0.5 bg-orange-500 transition-all duration-300 group-hover:w-full"></span>
                </a>
                <a href="#" class="relative group">
                    Portfolio
                    <span class="absolute left-0 -bottom-1 w-0 h-0.5 bg-orange-500 transition-all duration-300 group-hover:w-full"></span>
                </a>
                <a href="#" class="relative group">
                    Contact
                    <span class="absolute left-0 -bottom-1 w-0 h-0.5 bg-orange-500 transition-all duration-300 group-hover:w-full"></span>
                </a>
            </nav>

            <!-- CTA BUTTON -->
            <div class="hidden lg:block">
                <a href="#" class="bg-orange-500 text-white px-6 py-2 rounded-full font-semibold shadow-md hover:bg-black hover:text-orange-500 border border-orange-500 transition-all duration-300">
                    Get Quote
                </a>
            </div>

            <!-- MOBILE BUTTON -->
            <div class="lg:hidden">
                <button id="menu-btn" class="text-white focus:outline-none">
                    ☰
                </button>
            </div>

        </div>
    </div>

    <!-- MOBILE MENU -->
    <div id="mobile-menu" class="hidden lg:hidden bg-[#f8f5f0] border-t border-gray-200">
        <div class="px-6 py-4 space-y-4 font-medium text-white">
            <a href="#" class="block hover:text-orange-500">Home</a>
            <a href="#" class="block hover:text-orange-500">About</a>
            <a href="#" class="block hover:text-orange-500">Services</a>
            <a href="#" class="block hover:text-orange-500">Portfolio</a>
            <a href="#" class="block hover:text-orange-500">Contact</a>
            <a href="#" class="block bg-orange-500 text-white text-center py-2 rounded-full hover:bg-black hover:text-orange-500 border border-orange-500 transition">
                Get Quote
            </a>
        </div>
    </div>
</header>

<!-- MOBILE TOGGLE SCRIPT -->
<script>
    const btn = document.getElementById('menu-btn');
    const menu = document.getElementById('mobile-menu');

    btn.addEventListener('click', () => {
        menu.classList.toggle('hidden');
    });
</script>