@extends('component.main')
@section('content')

<!-- HERO SECTION -->
<section class="relative bg-gradient-to-br from-[#1f2229] via-[#2a2f38] to-[#1f2229] overflow-hidden">

    <!-- Subtle Glow Background -->
    <div class="absolute inset-0 bg-[radial-gradient(circle_at_top_right,rgba(255,106,0,0.15),transparent_60%)]"></div>

    <div class="max-w-7xl mx-auto px-6 py-20 lg:py-28 relative z-10">
        <div class="grid lg:grid-cols-2 gap-16 items-center">

            <!-- LEFT CONTENT -->
            <div class="text-center lg:text-left">

                <span class="inline-block px-4 py-1 mb-6 text-sm rounded-full 
                             bg-white/10 backdrop-blur-md border border-white/20 
                             text-[#FD5227]" data-aos="fade-left"
                     data-aos-delay="500">
                    🚀 Trusted IT Solutions Partner
                </span>

                <h1 class="text-4xl sm:text-5xl lg:text-6xl font-bold leading-tight text-white" data-aos="fade-up"
                     data-aos-delay="500">
                    Building Digital 
                    <span class="text-[#FD5227]">Excellence</span> 
                    for Modern Businesses
                </h1>

                <p class="mt-6 text-lg text-gray-300 max-w-xl mx-auto lg:mx-0" data-aos="fade-down"
                     data-aos-delay="500">
                    We craft powerful web applications, scalable backend systems, 
                    and stunning digital experiences that help brands grow faster 
                    and smarter in the digital world.
                </p>

                <!-- BUTTONS -->
                <div class="mt-8 flex flex-col sm:flex-row gap-4 justify-center lg:justify-start" data-aos="fade-right"
                     data-aos-delay="500">

                    <a href="#" 
                       class="px-8 py-3 rounded-full bg-[#FD5227] text-white font-semibold 
                              shadow-lg hover:bg-black hover:text-[#FD5227] 
                              border border-[#FD5227] transition-all duration-300" >
                        Get Started
                    </a>

                    <a href="#" 
                       class="px-8 py-3 rounded-full bg-white/10 backdrop-blur-md 
                              border border-white/20 text-white 
                              hover:bg-white hover:text-black 
                              transition-all duration-300">
                        View Portfolio
                    </a>

                </div>

                   <!-- Stats -->
                <div class="mt-10 grid grid-cols-3 gap-6">

                    <div class="p-6 rounded-2xl bg-white/5 backdrop-blur-lg border border-white/10 text-center" data-aos="fade-left"
                     data-aos-delay="500">
                        <h3 class="text-2xl font-bold text-orange-500">150+</h3>
                        <p class="text-gray-400 text-sm">Projects Delivered</p>
                    </div>

                    <div class="p-6 rounded-2xl bg-white/5 backdrop-blur-lg border border-white/10 text-center" data-aos="fade-left"
                     data-aos-delay="500">
                        <h3 class="text-2xl font-bold text-orange-500">5+</h3>
                        <p class="text-gray-400 text-sm">Years Experience</p>
                    </div>

                    <div class="p-6 rounded-2xl bg-white/5 backdrop-blur-lg border border-white/10 text-center" data-aos="fade-left"
                     data-aos-delay="500">
                        <h3 class="text-2xl font-bold text-orange-500">98%</h3>
                        <p class="text-gray-400 text-sm">Client Satisfaction</p>
                    </div>

                </div>

            </div>

            <!-- RIGHT VECTOR IMAGE -->
            <div class="relative">

                <div class="absolute -top-10 -right-10 w-72 h-72 bg-orange-500/20 rounded-full blur-3xl"></div>

                <img src="{{ asset('assets/images/banner.png') }}" 
                     alt="IT Solutions Vector"  data-aos="zoom-in"
                         data-aos-delay="300"
                     class="relative z-10 w-full max-w-lg mx-auto drop-shadow-2xl">

            </div>

        </div>
    </div>
</section>

{{-- ABUT SECTIN --}}

<section class="py-24 bg-[#fdf6ec] overflow-hidden">
    <div class="max-w-7xl mx-auto px-6 lg:px-16">

        <!-- Section Header -->
        <div class="max-w-3xl mb-16" 
             data-aos="fade-up">

            <div class="flex items-center gap-4 mb-6">
                <div class="w-12 h-[2px] bg-orange-500"></div>
                <span class="text-orange-600 font-semibold tracking-widest uppercase text-sm">
                    About Our Company
                </span>
            </div>

            <h2 class="text-4xl lg:text-5xl font-bold text-black leading-tight">
                We Build Powerful Backend Systems 
                <span class="text-orange-600">That Drive Modern Businesses</span>
            </h2>

            <p class="text-gray-700 mt-6 text-lg leading-relaxed">
                We are a premium IT company specializing in backend architecture, 
                enterprise solutions, and scalable infrastructure. 
                Our team of expert developers delivers secure, optimized, and high-
                performance systems built for long-term growth.
            </p>
        </div>

        <!-- Content Grid -->
        <div class="grid lg:grid-cols-2 gap-16 items-start">

            <!-- Left Info Block -->
            <div class="relative bg-white p-10 rounded-3xl 
                        shadow-[0_20px_60px_rgba(0,0,0,0.08)] 
                        border border-orange-100"
                 data-aos="fade-right"
                 data-aos-delay="200">

                <div class="absolute left-0 top-0 h-full w-2 bg-orange-500 rounded-l-3xl"></div>

                <h3 class="text-2xl font-semibold text-black mb-6">
                    Backend Coders Division
                </h3>

                <p class="text-gray-700 leading-relaxed mb-6">
                    Our backend engineers design high-availability systems using modern 
                    frameworks and secure APIs. We focus on performance optimization, 
                    database structuring, and enterprise-grade security.
                </p>

                <ul class="space-y-4 text-gray-800">
                    <li class="flex items-start gap-3">
                        <div class="w-3 h-3 bg-orange-500 rounded-full mt-2"></div>
                        Laravel & Advanced PHP Architecture
                    </li>
                    <li class="flex items-start gap-3">
                        <div class="w-3 h-3 bg-black rounded-full mt-2"></div>
                        API Development & Microservices
                    </li>
                    <li class="flex items-start gap-3">
                        <div class="w-3 h-3 bg-orange-400 rounded-full mt-2"></div>
                        Cloud Integration & Database Scaling
                    </li>
                </ul>

            </div>

            <!-- Right Stats + Values -->
            <div class="space-y-8">

                <!-- Stats Row -->
                <div class="grid grid-cols-2 gap-6">
                    <div class="bg-white p-8 rounded-2xl 
                                shadow-[0_15px_40px_rgba(0,0,0,0.06)] 
                                text-center"
                         data-aos="zoom-in"
                         data-aos-delay="300">

                        <h4 class="text-3xl font-bold text-black">150+</h4>
                        <p class="text-gray-600 mt-2">Enterprise Projects</p>
                    </div>

                    <div class="bg-white p-8 rounded-2xl 
                                shadow-[0_15px_40px_rgba(0,0,0,0.06)] 
                                text-center"
                         data-aos="zoom-in"
                         data-aos-delay="450">

                        <h4 class="text-3xl font-bold text-black">10+</h4>
                        <p class="text-gray-600 mt-2">Years Experience</p>
                    </div>
                    {{-- <div class="img" data-aos="zoom-out" data-aos-delay="200">
                        <img src="{{asset('assets/images/bannerb.png')}}" alt="">
                    </div> --}}
                </div>

                <!-- Mission Card -->
                <div class="bg-gradient-to-r from-orange-500 to-orange-400 
                            p-10 rounded-3xl shadow-xl text-white"
                     data-aos="fade-left"
                     data-aos-delay="500">

                    <h3 class="text-2xl font-semibold mb-4">
                        Our Mission
                    </h3>

                    <p class="leading-relaxed">
                        To deliver world-class backend solutions that combine performance, 
                        scalability, and security — empowering businesses to operate 
                        efficiently in a fast-moving digital world.
                    </p>
                </div>

            </div>

        </div>
    </div>
</section>








<!-- BACKEND CODERS LUXURY SECTION -->
<section class="relative py-24 bg-gradient-to-br from-[#1f2229] via-[#2a2f38] to-[#1f2229] overflow-hidden">

    <!-- Soft Orange Glow -->
    <div class="absolute -top-40 -right-40 w-96 h-96 bg-orange-500/20 rounded-full blur-3xl"></div>
    <div class="absolute -bottom-40 -left-40 w-96 h-96 bg-orange-500/10 rounded-full blur-3xl"></div>

    <div class="max-w-7xl mx-auto px-6 relative z-10">

        <!-- Section Header -->
        <div class="text-center mb-16">
            <h2 class="text-4xl lg:text-5xl font-bold text-white">
                Why Choose <span class="text-orange-500">Backend Coders</span>
            </h2>
            <p class="mt-6 text-gray-300 max-w-2xl mx-auto">
                We deliver scalable backend architecture, secure systems, and 
                high-performance digital solutions tailored for modern businesses.
            </p>
        </div>

        <!-- Glass Cards -->
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-10">

            <!-- Card -->
            <div class="relative p-8 rounded-3xl 
                        bg-white/5 backdrop-blur-xl 
                        border border-white/10
                        shadow-[0_10px_40px_rgba(0,0,0,0.3)]
                        hover:scale-105 transition duration-500 group">

                <div class="w-14 h-14 flex items-center justify-center 
                            rounded-2xl bg-orange-500/20 
                            text-orange-500 mb-6 
                            shadow-inner">
                    ⚙️
                </div>

                <h3 class="text-xl font-semibold text-white mb-4">
                    Scalable Architecture
                </h3>

                <p class="text-gray-400">
                    Enterprise-grade backend systems built for performance, 
                    reliability, and future growth.
                </p>

                <!-- Shimmer -->
                <div class="absolute inset-0 rounded-3xl 
                            bg-gradient-to-r from-transparent via-white/10 to-transparent 
                            translate-x-[-100%] group-hover:translate-x-[100%] 
                            transition duration-1000"></div>

            </div>

            <!-- Card -->
            <div class="relative p-8 rounded-3xl 
                        bg-white/5 backdrop-blur-xl 
                        border border-white/10
                        shadow-[0_10px_40px_rgba(0,0,0,0.3)]
                        hover:scale-105 transition duration-500 group">

                <div class="w-14 h-14 flex items-center justify-center 
                            rounded-2xl bg-orange-500/20 
                            text-orange-500 mb-6 
                            shadow-inner">
                    🔐
                </div>

                <h3 class="text-xl font-semibold text-white mb-4">
                    Secure & Reliable
                </h3>

                <p class="text-gray-400">
                    Advanced security layers and optimized server configurations 
                    to protect your business data.
                </p>

                <div class="absolute inset-0 rounded-3xl 
                            bg-gradient-to-r from-transparent via-white/10 to-transparent 
                            translate-x-[-100%] group-hover:translate-x-[100%] 
                            transition duration-1000"></div>

            </div>

            <!-- Card -->
            <div class="relative p-8 rounded-3xl 
                        bg-white/5 backdrop-blur-xl 
                        border border-white/10
                        shadow-[0_10px_40px_rgba(0,0,0,0.3)]
                        hover:scale-105 transition duration-500 group">

                <div class="w-14 h-14 flex items-center justify-center 
                            rounded-2xl bg-orange-500/20 
                            text-orange-500 mb-6 
                            shadow-inner">
                    🚀
                </div>

                <h3 class="text-xl font-semibold text-white mb-4">
                    High Performance
                </h3>

                <p class="text-gray-400">
                    Lightning-fast APIs and optimized databases for seamless 
                    user experiences.
                </p>

                <div class="absolute inset-0 rounded-3xl 
                            bg-gradient-to-r from-transparent via-white/10 to-transparent 
                            translate-x-[-100%] group-hover:translate-x-[100%] 
                            transition duration-1000"></div>

            </div>

        </div>

        <!-- CTA -->
        <div class="mt-20 text-center">
            <a href="#"
               class="inline-block px-10 py-4 rounded-full 
                      bg-orange-500 text-white font-semibold
                      shadow-lg hover:bg-black hover:text-orange-500 
                      border border-orange-500 
                      transition duration-300">
                Partner With Backend Coders
            </a>
        </div>

    </div>
</section>

{{-- service --}}
<section class="py-24  bg-[#fdf6ec]">
    <div class="max-w-7xl mx-auto px-6 lg:px-16">

        <!-- Section Header -->
        <div class="text-center max-w-3xl mx-auto mb-16">
            <div class="flex justify-center items-center gap-4 mb-6">
                <div class="w-12 h-[2px] bg-orange-500"></div>
                <span class="text-orange-600 font-semibold tracking-widest uppercase text-sm">
                    Our Services
                </span>
                <div class="w-12 h-[2px] bg-orange-500"></div>
            </div>

            <h2 class="text-4xl lg:text-5xl font-bold text-black leading-tight">
                Backend Solutions Built For 
                <span class="text-orange-600">Performance & Scale</span>
            </h2>

            <p class="text-gray-600 mt-6 text-lg leading-relaxed">
                We provide enterprise-grade backend services that ensure security, 
                scalability, and high performance for modern digital businesses.
            </p>
        </div>

        <!-- Services Grid -->
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-10">

            <!-- Service 1 -->
            <div class="bg-[#fdf6ec] p-10 rounded-3xl 
                        shadow-[0_20px_50px_rgba(0,0,0,0.05)] 
                        hover:shadow-[0_25px_60px_rgba(0,0,0,0.1)] 
                        transition duration-300 hover:-translate-y-2" data-aos="fade-right" data-aos-delay="200">

                <div class="w-14 h-14 bg-orange-500 text-white flex 
                            items-center justify-center rounded-2xl mb-6 text-xl">
                    ⚙
                </div>

                <h3 class="text-2xl font-semibold text-black mb-4">
                    Backend Development
                </h3>

                <p class="text-gray-700 leading-relaxed">
                    Custom backend systems built with Laravel & advanced PHP 
                    architecture to ensure security, speed, and scalability.
                </p>
            </div>

            <!-- Service 2 -->
            <div class="bg-[#fdf6ec] p-10 rounded-3xl 
                        shadow-[0_20px_50px_rgba(0,0,0,0.05)] 
                        hover:shadow-[0_25px_60px_rgba(0,0,0,0.1)] 
                        transition duration-300 hover:-translate-y-2" data-aos="zoom-up" data-aos-delay="300">

                <div class="w-14 h-14 bg-black text-white flex 
                            items-center justify-center rounded-2xl mb-6 text-xl">
                    🔗
                </div>

                <h3 class="text-2xl font-semibold text-black mb-4">
                    API & Microservices
                </h3>

                <p class="text-gray-700 leading-relaxed">
                    Secure RESTful APIs and scalable microservices 
                    architecture designed for seamless integrations.
                </p>
            </div>

            <!-- Service 3 -->
            <div class="bg-[#fdf6ec] p-10 rounded-3xl 
                        shadow-[0_20px_50px_rgba(0,0,0,0.05)] 
                        hover:shadow-[0_25px_60px_rgba(0,0,0,0.1)] 
                        transition duration-300 hover:-translate-y-2" data-aos="fade-left" data-aos-delay="200">

                <div class="w-14 h-14 bg-orange-400 text-white flex 
                            items-center justify-center rounded-2xl mb-6 text-xl">
                    ☁
                </div>

                <h3 class="text-2xl font-semibold text-black mb-4">
                    Cloud & Database Architecture
                </h3>

                <p class="text-gray-700 leading-relaxed">
                    Optimized cloud deployment, database scaling, 
                    and high-availability systems for enterprise growth.
                </p>
            </div>

        </div>

    </div>
</section>

{{--  --}}
<section class="py-24  bg-gradient-to-br from-[#363637] via-[#2a2f38] to-[#e8923d] overflow-hidden">
    <div class="max-w-7xl mx-auto px-6 lg:px-16">

        <!-- Section Header -->
        <div class="text-center max-w-3xl mx-auto mb-16" data-aos="fade-up">
            <div class="flex justify-center items-center gap-4 mb-6">
                <div class="w-12 h-[2px] bg-orange-500"></div>
                <span class="text-orange-600 font-semibold tracking-widest uppercase text-sm">
                    Technologies
                </span>
                <div class="w-12 h-[2px] bg-orange-500"></div>
            </div>

            <h2 class="text-4xl lg:text-5xl font-bold text-white leading-tight">
                Technologies We Work On
            </h2>

            <p class="text-gray-50 mt-6 text-lg leading-relaxed">
                We leverage modern and enterprise-grade technologies to build 
                scalable, secure, and high-performance digital solutions.
            </p>
        </div>

        <!-- Technology Grid -->
        <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-10">

            <!-- React -->
            <div class="bg-white p-8 rounded-3xl shadow-lg hover:shadow-xl 
                        transition duration-300 hover:-translate-y-3 border-t-4 border-orange-500"
                 data-aos="fade-up" data-aos-delay="100">

                <div class="w-14 h-14 mb-6 flex items-center justify-center 
                            bg-orange-100 rounded-xl text-orange-600">
                    <!-- React Icon -->
                    {{-- <svg xmlns="http://www.w3.org/2000/svg" 
                         class="w-8 h-8" fill="none" viewBox="0 0 24 24" 
                         stroke="currentColor" stroke-width="1.5">
                        <circle cx="12" cy="12" r="2" />
                        <ellipse cx="12" cy="12" rx="10" ry="4" />
                        <ellipse cx="12" cy="12" rx="4" ry="10" />
                    </svg> --}}
                    <img src="{{asset('assets/images/physics.gif')}}" alt="">
                </div>

                <h3 class="text-2xl font-semibold text-black mb-3">React JS</h3>
                <p class="text-gray-700 leading-relaxed">
                    Dynamic, responsive, and high-performing UI development 
                    using modern React architecture.
                </p>
            </div>

            <!-- Laravel -->
            <div class="bg-white p-8 rounded-3xl shadow-lg hover:shadow-xl 
                        transition duration-300 hover:-translate-y-3 border-t-4 border-orange-500"
                 data-aos="fade-up" data-aos-delay="200">

                <div class="w-14 h-14 mb-6 flex items-center justify-center 
                            bg-black rounded-xl text-white">
                    <!-- Laravel Icon -->
                    {{-- <svg xmlns="http://www.w3.org/2000/svg" 
                         class="w-8 h-8" fill="none" viewBox="0 0 24 24" 
                         stroke="currentColor" stroke-width="1.5">
                        <path d="M4 7l8-4 8 4v10l-8 4-8-4z" />
                    </svg> --}}
                    <img src="{{asset('assets/images/php.gif')}}" alt="">
                </div>

                <h3 class="text-2xl font-semibold text-black mb-3">
                    Laravel (PHP)
                </h3>

                <p class="text-gray-700 leading-relaxed">
                    Secure and scalable backend systems built with clean 
                    architecture and enterprise standards.
                </p>
            </div>

            <!-- Node -->
            <div class="bg-white p-8 rounded-3xl shadow-lg hover:shadow-xl 
                        transition duration-300 hover:-translate-y-3 border-t-4 border-orange-500"
                 data-aos="fade-up" data-aos-delay="300">

                <div class="w-14 h-14 mb-6 flex items-center justify-center 
                             rounded-xl text-orange-600">
                    <!-- Node Icon -->
                    {{-- <svg xmlns="http://www.w3.org/2000/svg" 
                         class="w-8 h-8" fill="none" viewBox="0 0 24 24" 
                         stroke="currentColor" stroke-width="1.5">
                        <path d="M12 2l9 5v10l-9 5-9-5V7l9-5z" />
                    </svg> --}}
                      <img src="{{asset('assets/images/nodejs.png')}}" alt="">
                </div>

                <h3 class="text-2xl font-semibold text-black mb-3">Node.js</h3>
                <p class="text-gray-700 leading-relaxed">
                    Real-time applications and scalable network systems 
                    powered by Node.js runtime.
                </p>
            </div>

            <!-- .NET -->
            <div class="bg-white p-8 rounded-3xl shadow-lg hover:shadow-xl 
                        transition duration-300 hover:-translate-y-3 border-t-4 border-orange-500"
                 data-aos="fade-up" data-aos-delay="400">

                <div class="w-14 h-14 mb-6 flex items-center justify-center 
                            bg-black rounded-xl text-white">
                    <!-- .NET Icon -->
                    {{-- <svg xmlns="http://www.w3.org/2000/svg" 
                         class="w-8 h-8" fill="none" viewBox="0 0 24 24" 
                         stroke="currentColor" stroke-width="1.5">
                        <rect x="4" y="4" width="16" height="16" rx="3"/>
                    </svg> --}}
                    <img src="{{asset('assets/images/net.png')}}" alt="">
                </div>

                <h3 class="text-2xl font-semibold text-black mb-3">.NET</h3>
                <p class="text-gray-700 leading-relaxed">
                    Enterprise-grade applications with superior reliability 
                    and high-level security.
                </p>
            </div>

            <!-- Android -->
            <div class="bg-white p-8 rounded-3xl shadow-lg hover:shadow-xl 
                        transition duration-300 hover:-translate-y-3 border-t-4 border-orange-500"
                 data-aos="fade-up" data-aos-delay="500">

                <div class="w-14 h-14 mb-6 flex items-center justify-center 
                            bg-orange-100 rounded-xl text-orange-600">
                    <!-- Mobile Icon -->
                    {{-- <svg xmlns="http://www.w3.org/2000/svg" 
                         class="w-8 h-8" fill="none" viewBox="0 0 24 24" 
                         stroke="currentColor" stroke-width="1.5">
                        <rect x="7" y="2" width="10" height="20" rx="2"/>
                        <circle cx="12" cy="18" r="1"/>
                    </svg> --}}
                    <img src="{{asset()}}" alt="">
                </div>

                <h3 class="text-2xl font-semibold text-black mb-3">Android</h3>
                <p class="text-gray-700 leading-relaxed">
                    Feature-rich Android applications tailored 
                    for modern business ecosystems.
                </p>
            </div>

            <!-- SQL -->
            <div class="bg-white p-8 rounded-3xl shadow-lg hover:shadow-xl 
                        transition duration-300 hover:-translate-y-3 border-t-4 border-orange-500"
                 data-aos="fade-up" data-aos-delay="600">

                <div class="w-14 h-14 mb-6 flex items-center justify-center 
                            bg-black rounded-xl text-white">
                    <!-- Database Icon -->
                    {{-- <svg xmlns="http://www.w3.org/2000/svg" 
                         class="w-8 h-8" fill="none" viewBox="0 0 24 24" 
                         stroke="currentColor" stroke-width="1.5">
                        <ellipse cx="12" cy="6" rx="8" ry="3"/>
                        <path d="M4 6v6c0 1.7 3.6 3 8 3s8-1.3 8-3V6"/>
                    </svg> --}}
                    <img src="{{asset()}}" alt="">
                </div>

                <h3 class="text-2xl font-semibold text-black mb-3">SQL</h3>
                <p class="text-gray-700 leading-relaxed">
                    Optimized database solutions ensuring data integrity 
                    and reliable performance.
                </p>
            </div>

        </div>
    </div>
</section>
@endsection