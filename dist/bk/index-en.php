<?php
    include('submit.php')
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="We develop technology and energy tailored to the intersection of Light Mobility, Smart Cities, Batteries, and Industry.">
    <link href="output.css" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/swiper@7/swiper-bundle.min.css"/>
    <script src="https://unpkg.com/swiper@7/swiper-bundle.min.js"></script>
    <script src="https://unpkg.com/@lottiefiles/lottie-player@latest/dist/lottie-player.js"></script>
    <script defer src="https://unpkg.com/@alpinejs/intersect@3.x.x/dist/cdn.min.js"></script>
    <script defer src="https://unpkg.com/alpinejs@3.7.0/dist/cdn.min.js"></script>
    <!-- <script src="https://www.google.com/recaptcha/api.js" async defer></script> -->
    <!-- Google tag (gtag.js) -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=G-40E9G9N2QB"></script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());
    
      gtag('config', 'G-40E9G9N2QB');
    </script>
    <style>
        [x-cloak] { display: none !important; }
    </style>

    <title>edmtech</title>
    <link rel="icon" type="image/x-icon" href="assets/imgs/favicon-07-1-32x32.png">
    
</head>
<body   x-data="{navbarOpen: false, scrolledFromTop: false, isModalOpen: false}"  
        @scroll.window="window.pageYOffset > 60 ? scrolledFromTop = true : scrolledFromTop = false" 
        class="font-sora font-normal text-sm w-full text-edm-gray1"
        x-on:keydown.escape="isModalOpen=false"> <!--comentado @scroll.window="window.pageYOffset > 60 ? scrolledFromTop = true : scrolledFromTop = false"-->
    <div class="relative z-1 min-h-screen bg-white">   
<!--MENU-->
        <div class="fixed w-screen bg-black bg-opacity-0 z-50 transition duration-100" :class="{'bg-opacity-50': scrolledFromTop}" > <!--navigation full width   :class="{'h-24': !scrolledFromTop, 'h-12': scrolledFromTop}"-->
        <?php
                include("menu-en.html")
            ?>
        </div>
<!--END - MENU-->
        <main class="relative z-10 bg-white ">
<!--HEADER-->
            <header class="z-0 relative flex  h-screen items-center justify-center overflow-hidden "><!-- -mt-16 -->
                <div class="max-w-screen-xl mx-auto z-30 p-20"> <!---->
                    <h2 class="text-xl sm:text-3xl lg:text-4xl text-white font-medium ">
                        <p>We build tailored tech and energy.</p></br>
                        <p> Our fullstack engineering integrates electronics and mechanical development for an exclusive solution.</br>
                        Our production line brings it into reality.

                        </p>
                    </h2>
                    <button class="bg-black text-white px-4 py-2 mt-10 flex" 
                            @click="isModalOpen = true">watch video
                        <svg xmlns="http://www.w3.org/2000/svg" class="pl-2 h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                        </svg>
                    </button>

                    <div x-cloak x-show="isModalOpen" 
                        class="absolute  inset-0 flex items-center justify-center bg-gray-700 bg-opacity-50">
                        <div    @click.away="isModalOpen = false" 
                                class="max-w-screen-xl max-h-full">
                            <div class="flex items-center justify-end">
                                <svg @click="isModalOpen=false" xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                </svg>             
                            </div>
                            <video loop controls class=" md:p-16 p-6 bg-white ">
                                <source src="assets/videos/homepage_video.mp4" type="video/mp4"/><!--mudar isto-->
                                Your browser does not support the video tag.
                            </video>
                        </div>
                    </div>  
                </div>
                <video autoplay loop muted class="absolute  z-10 w-auto min-w-full min-h-full max-w-none">
                    <source src="assets/videos/homepage_red.mp4" type="video/mp4"/>
                    Your browser does not support the video tag.
                </video>
            </header>
<!--END - HEADER-->

<!---APRESENTAÇÃO EMPRESA-->
            <section >
                <div class="relative z-10 md:grid grid-cols-2 max-w-screen-xl mx-auto lg:mt-24 mt-8 p-8 " >
                    <div class="lg:px-12" x-intersect="$el.classList.add('fadeInLtR-class')" >
                        <img class="shadow-[0_20px_30px_-20px_rgba(0,0,0,0.5)]" src="assets/imgs/home_building_edmtech.webp" />
                    </div>
                    <div>
                        <div x-data="{ openTab: 1 }" class="py-6 md:px-12">
                            <ul class="lg:flex text-left">
                                <li @click="openTab = 1" :class="{ '-mb-px': openTab === 1 }" class=" mr-6 m-px">
                                    <a :class="openTab === 1 ? 'text-700 text-edm-red border-b border-black' : 'text-edm-gray2 hover:text-black'" class="bg-white inline-block py-2 pr-x font-semibold" href="javascript:void(0);">edmtech</a>
                                </li>
                                <li @click="openTab = 2" :class="{ '-mb-px': openTab === 2 }" class="mr-6 m-px">
                                    <a :class="openTab === 2 ? 'text-700 text-edm-red border-b border-black' : 'text-edm-gray2 hover:text-black'" class="bg-white inline-block py-2 pr-x font-semibold" href="javascript:void(0);">Mission&Values</a>
                                </li>
                                <li @click="openTab = 3" :class="{ '-mb-px': openTab === 3 }" class="mr-6 m-px">
                                    <a :class="openTab === 3 ? 'text-700 text-edm-red border-b border-black' : 'text-edm-gray2 hover:text-black'" class="bg-white inline-block py-2 pr-x font-semibold" href="javascript:void(0);">Our story</a>
                                </li>
                            </ul>
                            <div class="w-full pt-8 pl-6">
                                <div x-show="openTab === 1">EDMTECH is a technological development company. Our know-how has allowed us to expand to every production stage. Our clients can count on seemless product development all the way to production
                                </div>
                                <div x-show="openTab === 2">EDMTECH is guided by a value set that defines the XXI century: environmental protection, resource optimization and quality of life. Throughout the process, our clients can count on open communication channels, competitive pricing and innovation.
                                </div>
                                <div x-show="openTab === 3">EDMTECH is 10 years old in 2021. Starting out as technological development company called Engenho-de-Mestre with a small lab focused on electronics, design and mechanical engineering, it later took the initials of those areas of expertise and changed its name to edmtech, a company that can now both develop and produce turn key solutions all the way from proof of concept to production.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="relative max-w-screen-xl mx-auto md:pb-36 -mt-24 pb-12 px-8 z-0">
                    <img src="assets/imgs/home_map_edmtech.webp" alt="worldmap" x-intersect="$el.classList.add('fadeGrowUp-class')"/>
                    <div class="border-t border-black font-medium m-12 xl:m-0 text-black">edmtech footprint</div>
                </div>
                <div class="grid grid-cols-5">
                    <div class="border-t-4 border-edm-red"></div>
                    <div class="border-t-4 border-edm-orange"></div>
                    <div class="border-t-4 border-edm-blue2"></div>
                    <div class="border-t-4 border-edm-blue3"></div>
                    <div class="border-t-4 border-y-edm-blue4"></div>
                </div>
            </section>
<!--END-APRESENTAÇÃO EMPRESA-->

<!--AREAS DE ATUAÇÃO-->
            <section class="bg-edm-blue1 lg:pt-32">
                <div class="md:max-w-screen-xl mx-auto md:grid grid-cols-2  justify-center items-center"" >
                    <div class="flex basis-1/2 justify-end">
                        <lottie-player class="align-right" src="https://assets6.lottiefiles.com/packages/lf20_ss0n5hmz.json" background="transparent"  speed="1"  style="width: 700px; height: 700px;" loop autoplay>
                        </lottie-player>
                    </div>
                    <div>
                        <!--accordion section-->
                        <div class="flex justify-left">
                            <div class="mr-8 pl-8 md:pl-0 text-white">
                                <h1 class="font-medium max-w-xl mx-auto pt-10 pb-4 text-3xl">focus areas</h1>
                                <!-- Accordion-->
                                    <div class="max-w-xl mx-auto pl-12" x-data="{selected:0}">
                                        <ul class="shadow-box">

                                        <!-- OPTION 1 -->    

                                            <li class="relative ">
                                                <button type="button" class="w-full px-4 py-2 text-left" @click="selected !== 1 ? selected = 1 : selected = null">
                                                    <div class="flex items-center justify-between border-b pb-4">
                                                        <span>labs</span>
                                                        <span class="ico-plus">
                                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                                            </svg>
                                                        </span>
                                                    </div>
                                                </button>
                                                <div class="relative overflow-hidden transition-all max-h-0 duration-700"  x-ref="container1" x-bind:style="selected == 1 ? 'max-height: ' + $refs.container1.scrollHeight + 'px' : ''">
                                                    <div class="px-4 py-6">
                                                        <p>Our company was founded on First Principles technological innovation, and the need to question old premises. Before we ask "Why?", we ask "Why not?".</p>
                                                        <p>edm.labs is the start of every project. It's the lab where we ask questions, explore and quickly iterate, intersecting knowledge on the areas of electronics, design and mechanics.</p>
                                                    </div>
                                                </div>
                                            </li>
                                            
                                        <!-- OPTION 2 -->    

                                            <li class="relative ">
                                                <button type="button" class="w-full px-4 py-2 text-left" @click="selected !== 2 ? selected = 2 : selected = null">
                                                    <div class="flex items-center justify-between border-b pb-4">
                                                        <span>industry</span>
                                                        <span class="ico-plus">
                                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                                            </svg>
                                                        </span>
                                                    </div>
                                                </button>
                                                <div class="relative overflow-hidden transition-all max-h-0 duration-700"  x-ref="container2" x-bind:style="selected == 2 ? 'max-height: ' + $refs.container2.scrollHeight + 'px' : ''">
                                                    <div class="px-4 py-6">
                                                        <p>Our connection to industries and manufacturing is carved in our DNA. We speak the same language, face the same challenges and share successes.</p>
                                                        <p>edm.industry is the branch that runs projects directly connected to the manufacturing industry. These projects are always unique with specific demands and goals.</p>
                                                    </div>
                                                </div>
                                            </li>
                                            
                                        <!-- OPTION 3 -->    

                                            <li class="relative ">
                                                <button type="button" class="w-full px-4 py-2 text-left" @click="selected !== 3 ? selected = 3 : selected = null">
                                                    <div class="flex items-center justify-between border-b pb-4">
                                                        <span>smartcities</span>
                                                        <span class="ico-plus">
                                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                                            </svg>
                                                        </span>
                                                    </div>
                                                </button>
                                                <div class="relative overflow-hidden transition-all max-h-0 duration-700"  x-ref="container3" x-bind:style="selected == 3 ? 'max-height: ' + $refs.container3.scrollHeight + 'px' : ''">
                                                    <div class="px-4 py-6">
                                                        <p>Cities are growing more alive each day. The partnerships we have been developing with Municipalities and other entities over the years have the ultimate goal of improving the life quality of its citizens.</p>
                                                        <p>edm.smartcities projects have a lasting and positive impact on everyday lives.</p>
                                                    </div>
                                                </div>
                                            </li>

                                            <!-- OPTION 4 -->    

                                            <li class="relative ">
                                                <button type="button" class="w-full px-4 py-2 text-left" @click="selected !== 4 ? selected = 4 : selected = null">
                                                    <div class="flex items-center justify-between border-b pb-4">
                                                        <span>mobility</span>
                                                        <span class="ico-plus">
                                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                                            </svg>
                                                        </span>
                                                    </div>
                                                </button>
                                                <div class="relative overflow-hidden transition-all max-h-0 duration-700"  x-ref="container4" x-bind:style="selected == 4 ? 'max-height: ' + $refs.container4.scrollHeight + 'px' : ''">
                                                    <div class="px-4 py-6">
                                                        <p>Urban mobility projects are complex multidisciplinary challenges which require the seemless coordination of multiples partners.
                                                            Throughout the years EDMETCH has developed a network of partneships and know-how which is able to successfully implement environmentally friendly complex mobility system, as you can see in our Case Studies section.</p>
                                                        <p>edm.mobility has successfully implemented such projects in numerous cities and those numbers keep growing YOY.</p>
                                                    </div>
                                                </div>
                                            </li>

                                            <!-- OPTION 5 -->    

                                            <li class="relative ">
                                                <button type="button" class="w-full px-4 py-2 text-left" @click="selected !== 5 ? selected = 5 : selected = null">
                                                    <div class="flex items-center justify-between border-b pb-4">
                                                        <span>batteries</span>
                                                        <span class="ico-plus">
                                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                                                            </svg>
                                                        </span>
                                                    </div>
                                                </button>
                                                <div class="relative overflow-hidden transition-all max-h-0 duration-700"  x-ref="container5" x-bind:style="selected == 5 ? 'max-height: ' + $refs.container5.scrollHeight + 'px' : ''">
                                                    <div class="px-4 py-6">
                                                        <p>edm.batteries develops and produces autonomously batteries with different specs and end-goals. The development and production of custom batteries opens the doors to many innovative solutions. </p>
                                                        <p>They are becoming the ideal solution to countless systems, whether in the areas of mobility, industry, smart cities, etc.</p>
                                                    </div>
                                                </div>
                                            </li>
                                        </ul>
                                    </div>
                            </div>
                        </div>
                        <button class="bg-edm-red text-white px-4 py-2 mt-16 flex ml-8" >know more
                            <svg xmlns="http://www.w3.org/2000/svg" class="pl-2 h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                            </svg>
                        </button>
                    </div>
                </div>
                <div class="transform translate-y-8">
                    <div class=" md:grid grid-cols-5 gap-x-4 justify-center mt-12 lg:px-24 px-4">
                        <div class="mx-auto w-max md:w-auto mt-10 " x-intersect="$el.classList.add('fadeUp-class')">
                            <img src="assets/imgs/logos_areas_labs.png" alt="" class="py-p w-48 ">
                            <img src="assets/imgs/home_labs_AA_300x300.jpg" alt="" class="border-t-4 border-edm-red">
                        </div>
                        <div class="mx-auto w-max md:w-auto mt-10" x-intersect="$el.classList.add('fadeUp-class')">
                            <img src="assets/imgs/logos_areas_industry.png" alt="" class="py-p w-48 ">
                            <img src="assets/imgs/home_industry_AA-300x300.jpg" alt="" class="border-t-4 border-edm-orange">
                        </div>
                        <div class="mx-auto w-max md:w-auto mt-10" x-intersect="$el.classList.add('fadeUp-class')">
                            <img src="assets/imgs/logos_areas_smartcities.png" alt="" class="py-p w-48 ">
                            <img src="assets/imgs/home_smartcities_AA_300x300.jpg" alt="" class="border-t-4 border-edm-blue2">
                        </div>
                        <div class="mx-auto w-max md:w-auto mt-10" x-intersect="$el.classList.add('fadeUp-class')">
                            <img src="assets/imgs/logos_areas_mobility.png" alt="" class="py-p w-48 ">
                            <img src="assets/imgs/home_mobility_AA_300x300.jpg" alt="" class="border-t-4  border-edm-blue4">
                        </div>
                        <div class="mx-auto w-max md:w-auto mt-10" x-intersect="$el.classList.add('fadeUp-class')">
                            <img src="assets/imgs/logos_areas_batteries.png" alt="" class="py-p w-48 ">
                            <img src="assets/imgs/home_batteries_AA-300x300.jpg" alt="" class="border-t-4 border-edm-blue3">
                        </div>                   
                    </div>
                </div>
            </section>
<!--END-AREAS DE ATUAÇÃO-->

<!--FORMA DE TRABALHO-->
            <section>
                <div class="md:grid grid-cols-2 gap-x-2 md:max-w-screen-xl mx-auto md:my-48 my-36 md:pl-52" >
                    <div class="px-4 -mt-8">
                        <div class="text-9xl font-thin md:-ml-24 text-black">01_</div>
                        <div class="font-semibold text-3xl  pt-4 text-black">development</div>
                        <div class=" pt-4">The first step to starting a project is to assess the state of the art and the potential competion a project faces. A successful deepdive helps to delineate goals and risks, as well as fuel a productive and creative process. The end goal should be a clear briefing and budget. </br>
                            Uma boa resposta resulta de uma boa pergunta.</div>
                        <div class="pt-4">Contact us through our  <a href="mailto:dev@edmtech.pt" class="text-edm-blue3 font-bold">development department</a></div>

                    </div>
                    <div x-intersect="$el.classList.add('fadeInRtL-class')">
                        <img class="mt-8 md:mt-0" src="assets/imgs/home_work_dev.jpg" alt="" >
                    </div>
                </div>
                <div class="md:grid grid-cols-2 gap-x-2 md:max-w-screen-xl mx-auto md:my-48 my-36 md:pl-52" >
                    <div class="px-4 -mt-8">
                        <div class="text-9xl font-thin md:-ml-24 text-black">02_</div>
                        <div class="font-semibold text-3xl  pt-4 text-black">production</div>
                        <div class=" pt-4">EDMTECH now relies on its own growing production capabilities and strives to build in-house whenever possible. This need grew as we felt we had to control every step of development and production in order to optimize costs and add flexibility to the production process.</div>
                        <div class="pt-4">Contact us through our  <a href="mailto:prod@edmtech.pt" class="text-edm-blue3 font-bold">production department</a></div>

                    </div>
                    <div x-intersect="$el.classList.add('fadeInRtL-class')">
                        <img class="mt-8 md:mt-0" src="assets/imgs/home_work_prod.jpg" alt="">
                    </div>
                </div>
                <div class="md:grid grid-cols-2 gap-x-2 md:max-w-screen-xl mx-auto md:my-48 my-36 md:pl-52" >
                    <div class="px-4 -mt-8">
                        <div class="text-9xl font-thin md:-ml-24 text-black">03_</div>
                        <div class="font-semibold text-3xl  pt-4 text-black">final product</div>
                        <div class=" pt-4">We deliever a final product, whether prototype or production, which mirror our careful quality control and attention to detail.</br>
                            Maintenance may also be needed and EDMTECH can provide technical support.</div>
                        <div class="pt-4">Contact us through our  <a href="mailto:info@edmtech.pt" class="text-edm-blue3 font-bold">sales department</a></div>

                    </div>
                    <div x-intersect="$el.classList.add('fadeInRtL-class')">
                        <img class="mt-8 md:mt-0" src="assets/imgs/home_work_final.jpg" alt="">
                    </div>
                </div>
<!--END-FORMA DE TRABALHO-->
<!--CASE STUDIES-->
   
            </section >
            <section class=" lg:flex items-start mt-36">        
                <div class="transform lg:translate-x-36 border-l border-black px-12 pb-8 mb-8 mx-12 min-w-[20%] md:max-w-[50%] max-w-[75%] bg-white z-20 ">
                    <div class=" text-black text-5xl font-semibold">
                        case studies
                    </div>
                    <p class="pt-4">Our projects are born as challenges by our clients and are unique as they are. On this section, find out how our knowledge and solutions helped clients reach their goals and tranformed projects into reality.</p>
                    <a href="casos_estudo-en.php">
                        <button class="bg-edm-red text-white px-4 py-2 mt-4 flex" >know more
                            <svg xmlns="http://www.w3.org/2000/svg" class="pl-2 h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 12l3-3 3 3 4-4M8 21l4-4 4 4M3 4h18M4 4h16v12a1 1 0 01-1 1H5a1 1 0 01-1-1V4z" />
                            </svg>
                        </button>
                    </a>
                </div>
                <div class="swiper mySwiper min-w-[60%]" x-intersect="$el.classList.add('fadeUp-class')">
                    <!-- Additional required wrapper -->
                    <div class="swiper-wrapper ">
                    <!-- Slides -->
                        <div class="swiper-slide pl-24 pr-24 md:pr-36  pb-24 md:pt-96 pt-48 bg-cover" style="background: linear-gradient(#00000080, #00000080), url(assets/imgs/home_CS-wind-turbine.jpg) no-repeat; height: 80vh; background-size: cover">
                            
                            <div class="font-light text-2xl text-white">Temperature Control System</div>
                            <div class="text-white xl:w-2/3  mt-2">This solution allows for the real-time monitorization of up to 24 temperature sensors during the moulding processes of wind turbine blades.</div>
                            <a href="casos_estudo-en.php#p3">
                                <button class="bg-black text-white px-4 py-2 mt-4 flex" >deep dive
                                    <svg xmlns="http://www.w3.org/2000/svg" class="pl-2 h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                                    </svg>
                                </button>
                            </a>
                        </div>
        
                        <div class="swiper-slide pl-24 pr-24 md:pr-36 pb-24 md:pt-96 pt-48 bg-cover" style="background: linear-gradient(#00000080, #00000080), url(assets/imgs/home_CS-bike.webp) no-repeat; height: 80vh; background-size: cover">
                            <div class="font-light text-2xl text-white ">Emergency Battery for High Sea Farm Fishing</div>
                            <div class="text-white xl:w-2/3 mt-2">Successful and healthy aquaculture projects need constant monitorization, but also face the obstacle of being setup dozens of miles away from the coast.</div>
                            <a href="casos_estudo-en.php#p1">
                                <button class="bg-black text-white px-4 py-2 mt-4 flex" >deep dive
                                    <svg xmlns="http://www.w3.org/2000/svg" class="pl-2 h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                                    </svg>
                                </button>
                            </a>
                        </div>

                        <div class="swiper-slide pl-24 pr-24 md:pr-36 pb-24 md:pt-96 pt-48 bg-cover" style="background: linear-gradient(#00000080, #00000080), url(assets/imgs/home_CS-sea.webp) no-repeat; height: 80vh; background-size: cover">
                            <div class="font-light text-2xl text-white">Bikesharing EDMTECH</div>
                            <div class="text-white xl:w-2/3  mt-2">The development of Lisbon's bikesharing system in 2017 kickstarted a number of other bikesharing and mobility projects in different cities.</div>
                            <a href="casos_estudo-en.php#p5">
                                <button class="bg-black text-white px-4 py-2 mt-4 flex" >deep dive
                                    <svg xmlns="http://www.w3.org/2000/svg" class="pl-2 h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                                    </svg>
                                </button>
                            </a>
                        </div>
                        
                        </div>
                        <!-- If we need pagination -->
                        <div class="swiper-pagination"></div>
                    
                        <!-- If we need navigation buttons -->
                        <div class="swiper-button-prev"></div>
                        <div class="swiper-button-next"></div>
                    </div>
                </div>
            </section>
<!--END - CASOS DE ESTUDO-->

<!--CONTACTOS-->
            <section class="relative z-10 bg-white " >
                <div class="md:max-w-screen-xl mx-auto md:grid grid-cols-2 ">
                    <div class="pl-24 pt-28 md:pt-12 pr-12">
                        <p class="text-2xl font-light text-black">Send us a message, we'll get back to you a soon as possible.</p>
                        <ul class="pt-8 pl-8 font-medium">
                            <li class="flex pt-4"><svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-edm-blue3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                </svg>
                                <p class="text-md pl-2 mt-px">info@edmtech.pt
                            <li class="flex pt-4"><svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-edm-blue3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                                </svg>
                                <p class="text-md pl-2 mt-px">Rua das Sudas s/n, 3770-067 Oiã, Portugal</p>                               
                            </li>
                            <li class="flex pt-4"><svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-edm-blue3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                                <p class="text-md pl-2 mt-px">40°32'21. 8°31'42., R. 5 0"N</p>
                            </li>
                            <li class="flex pt-4"><svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-edm-blue3" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path strokeLinecap="round" strokeLinejoin="round" d="M10.5 1.5H8.25A2.25 2.25 0 0 0 6 3.75v16.5a2.25 2.25 0 0 0 2.25 2.25h7.5A2.25 2.25 0 0 0 18 20.25V3.75a2.25 2.25 0 0 0-2.25-2.25H13.5m-3 0V3h3V1.5m-3 0h3m-3 18.75h3" />                               
                                </svg>
                                <p class="text-md pl-2 mt-px">(+351) 234 728 345 &ensp; :: Call to Landline Network ::</p>
                            </li>
                        </ul>
                    </div>
                    <div class="mx-12 md:ml-0 lg:mr-36 bg-edm-blue3 md:-mt-8 mt-12 p-12" x-intersect="$el.classList.add('fadeUp-class')" > <!--email form-->
                        <?php
                            include('contact-form-en.html')
                        ?>
                        <div class="text-white mt-2" id="result">
                            <?php
                                if ($emailSentSuccessfully === true) {
                                    echo '<div id="success"></div>';
                                } else {
                                    echo '<div id="fail"></div>';
                                }
                            ?>
                        </div>

                    </div> <!--END email form-->
                </div>
                <div class="pt-24 " >
                    <a class=" " href="https://www.google.com/maps/place/Engenho+de+Mestre,+LDA+-+EDM/@40.5392792,-8.532875,15.5z/data=!4m5!3m4!1s0xd23a6e1deae62f5:0xe7a17253ec39621e!8m2!3d40.5391826!4d-8.5284677">
                        <img class="object-none  h-[75vh] w-full" src="assets/imgs/home_map_1.png" alt="">
                    </a>
                </div>
            </section>
            
<!--END-CONTACTOS-->
            
<!--OUTROS-->
            <section class="relative z-10 bg-white ">
                <div class="md:max-w-screen-xl mx-auto md:grid grid-cols-3 justify-between lg:px-36 py-16 gap-x-12" >
                    <div class="mx-auto mt-16">
                        <div class="bg-edm-blue3  h-24 w-24 flex rounded-full rotate-45 justify-center items-center text-center mx-auto width-min" x-intersect="$el.classList.add('fadeGrowRot-class')">
                            <a href="areas-en.php"><svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8  text-white " fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7l4-4m0 0l4 4m-4-4v18" />
                            </svg></a>
                        </div>
                        <h3 class="font-bold text-2xl text-center mt-8 text-black">
                            Focus Areas
                        </h3>
                        <p class="text-center mt-4">EDMTECH works in different but intersecting fronts, maximizing its know-how, partnerships and synergies created throughout the years.</p>
                    </div>
                    <div class="mx-auto mt-16">
                        <div class="bg-edm-blue3  h-24 w-24 flex rounded-full rotate-45 justify-center items-center text-center mx-auto width-min" x-intersect="$el.classList.add('fadeGrowRot-class')">
                            <a href="batteries-en.php"><svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8  text-white " fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7l4-4m0 0l4 4m-4-4v18" />
                            </svg></a>
                        </div>
                        <h3 class="font-bold text-2xl text-center mt-8 text-black">
                            Batteries
                        </h3>
                        <p class="text-center mt-4">Our experience in customized battery development and production allows us to create the perfect solution for you.</p>
                    </div>
                    <div class="mx-auto mt-16">
                        <div class="bg-edm-blue3  h-24 w-24 flex rounded-full rotate-45 justify-center items-center text-center mx-auto width-min" x-intersect="$el.classList.add('fadeGrowRot-class')">
                            <a href="casos_estudo-en.php"><svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8  text-white " fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7l4-4m0 0l4 4m-4-4v18" />
                            </svg></a>
                        </div>
                        <h3 class="font-bold text-2xl text-center mt-8 text-black">
                            Case Studies
                        </h3>
                        <p class="text-center mt-4">Our Case Studies are detailed explorations of different projects we worked on, what we created in the end and how.</p>
                    </div>                      
                </div>
            </section>
<!--END OUTROS-->


        </main>
    </div>
<!--FOOTER-->
    <?php
        include('footer-en.php')
    ?>
<!--END-FOOTER-->
    
<!--SCRIPTS-->


 <script src="scripts.js"></script> 
</body>
</html>

