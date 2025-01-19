<?php
    include('submit-batteries.php')
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="We develop and manufacture tailored energy storage solutions for Light Mobility, Smart Cities, and Industry.">
    <link href="output.css" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/swiper@7/swiper-bundle.min.css"/>
    <script src="https://unpkg.com/swiper@7/swiper-bundle.min.js"></script>
    <script src="https://unpkg.com/@lottiefiles/lottie-player@latest/dist/lottie-player.js"></script>
    <script defer src="https://unpkg.com/@alpinejs/intersect@3.x.x/dist/cdn.min.js"></script>
    <script defer src="https://unpkg.com/alpinejs@3.7.0/dist/cdn.min.js"></script>
   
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


    <title>edmtech | Baterias</title>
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
            <header class="z-0 relative flex  h-screen justify-center overflow-hidden items-center"><!-- -mt-16 -->
                <div class="max-w-screen-xl mx-auto z-30 "> <!---->
                        
                    <section class=" " > <!--border-8 border-red-600  -->
                        <div class="md:max-w-screen-xl mx-auto md:grid grid-cols-3  px-12 md:px-0"> <!-- border-8 border-blue-600-->
                            <img class=" col-span-2 " src="assets/imgs/home_batteries_illo_edmtech_white.png" alt="">
                            <div class="text-white grid content-end md:-ml-24">
                                <!-- border-8 border-green-600 -->
                                <p class="text-xl font-light leading-relaxed pr-6 ">
                                    <span class="underline-6-black font-semibold ">We develop and produce custom batteries with a wide range of specs.</span> 
                                    </br>
                                    From development to production, edm.batteries has been creating a wide range of solutions for our clients. Our batteries include custom BMS (Battery Management System), electronics, casing and IoT integration and development. 
                                </p>
                                <button class=" text-white  bg-black px-4 py-2 mt-10 flex w-max" 
                                        @click="isModalOpen = true">
                                        watch video
                                        <svg xmlns="http://www.w3.org/2000/svg" class="pl-2 h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                                        </svg>
                                </button>                                    
                            </div>                                
                        </div>                           
                    </section>

                    <div x-cloak x-show="isModalOpen" 
                        class="absolute inset-0 flex items-center justify-center bg-gray-700 bg-opacity-50">
                        <div    @click.away="isModalOpen = false" 
                                class="max-w-screen-xl max-h-full">
                            <div class="flex items-center justify-end">
                                <svg @click="isModalOpen=false" xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                </svg>             
                            </div>
                            <video autoplay loop muted controls class=" ">
                                <source src="assets/videos/batteries_vid_1080.mp4" type="video/mp4"/>
                                Your browser does not support the video tag.
                            </video>
                        </div>
                    </div>

                </div>

                <video autoplay loop muted class="absolute z-10 w-auto min-w-full min-h-full max-w-none">
                    <source src="assets/videos/batteries_vid-blue.mp4" type="video/mp4"/>
                    Your browser does not support the video tag.
                </video>
                
            </header>
<!--END - HEADER-->


<!---APRESENTAÇÃO BATERIAS-->
            <section >
                <div class="relative md:grid grid-cols-2 max-w-screen-xl my-36 mx-auto items-center" >
                    <div class="md:pl-24 pl-12">
                        <h2 class="font-semibold text-4xl  text-black">
                        Smart  Batteries are living organisms.
                        </h2>
                        <p class="mt-8 text-xl font-light leading-relaxed">
                            Batteries are living entities.
                            </br> 
                            To optimize a battery's life cycle, we need to balance 3 key elements perfectly:
                            <span class=" underline-6 font-semibold "> cell selection</span>, <span class=" underline-6 font-semibold ">BMS</span> and <span class=" underline-6 font-semibold ">casing</span>.
                            We achieve that by ensuring the in-house multidisciplinary development of all elements.  
                        </p>
                    </div>
                    <div class="-z-10  -md:ml-12">
                        <video autoplay loop>
                            <source src="assets/videos/home_waves.mp4" type="video/mp4">
                            Your browser does not support the video tag.
                        </video>
                                                    
                    </div>
                </div>             
            </section>

            <section class="md:grid grid-cols-3 h-auto">
                <a href="baterias-ev-lev-en">
                    <div class="relative w-full bg-center bg-contain  bg-no-repeat bg-[url('assets/imgs/ES_1.jpg')] overflow-hidden" style="padding-bottom: 100%;">
                        <div class="absolute inset-0 flex flex-col items-center justify-center text-2xl text-center font-semibold text-white md:hover:bg-edm-blue4/70 md:bg-transparent bg-edm-blue4/70">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16  text-white rotate-45 mb-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M8 7l4-4m0 0l4 4m-4-4v18" />
                            </svg>  
                            <p>Electric Vehicles</p>
                            <p>Light Mobility</p>
                        </div>
                    </div>
                </a>
                <a href="baterias-residencial-en">
                    <div class="relative w-full bg-center bg-contain  bg-no-repeat bg-[url('assets/imgs/ES_2.jpg')] overflow-hidden" style="padding-bottom: 100%;">
                        <div class="absolute inset-0 flex flex-col items-center justify-center text-2xl text-center font-semibold text-white md:hover:bg-edm-blue2/70 md:bg-transparent bg-edm-blue2/70">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16  text-white rotate-45 mb-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M8 7l4-4m0 0l4 4m-4-4v18" />
                            </svg>      
                            <p class="">Residential Units</p>
                        </div>
                    </div>
                </a>
                <a href="baterias-industrial-en">
                    <div class="relative w-full bg-center bg-contain  bg-no-repeat bg-[url('assets/imgs/ES_3.jpg')] overflow-hidden" style="padding-bottom: 100%;">
                        <div class="absolute inset-0 flex flex-col items-center justify-center text-2xl text-center font-semibold text-white md:hover:bg-edm-orange/70 md:bg-transparent bg-edm-orange/70">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16  text-white rotate-45 mb-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M8 7l4-4m0 0l4 4m-4-4v18" />
                            </svg>      
                            <p>ESS Energy Storage Systems</p>
                            <p>Industrial Aplications</p>
                        </div>
                    </div>
                </a>
            </section>
            

<!---END-APRESENTAÇÃO BATERIAS-->


            

<!--CINCO CARACTERÍSTICAS BATERIAS-->
            <div class="pb-36 pt-12 md:px-12">
            <div class=" max-w-screen-xl mx-auto " >
                    <div class="md:grid grid-cols-3 justify-between lg:px-36 gap-x-4">
                        <div class="mx-auto text-center pt-12 w-80 md:w-full xl:px-12"><!--coluna-->
                            <img class="mx-auto pb-4 " src="assets/imgs/bat_icons-23.png" alt="">
                            <h1 class="text-lg text-gray-900 py-4">Custom Batteries</h1>
                            <p class="py-2">We develop and produce a wide variety of lithium based custom batteries, created to meet the needs of our clients.</p>
                        </div><!--coluna-->
                        <div class="mx-auto text-center pt-12 w-80 md:w-full xl:px-12">
                            <img class="mx-auto pb-4 " src="assets/imgs/bat_icons-24.png" alt="">
                            <h1 class="text-lg text-gray-900 py-4">The Best Brands</h1>
                            <p class="py-2">We use only the best brands on production. Price and quality are always a important variables on a project. Made in the EU.</p>
                        </div><!--coluna-->
                        <div class="mx-auto text-center pt-12 w-80 md:w-full xl:px-12">
                            <img class="mx-auto pb-4 " src="assets/imgs/bat_icons-25.png" alt="">
                            <h1 class="text-lg text-gray-900 py-4">Quality Control</h1>
                            <p class=" py-2">We have quality control at every stage of production making sure we deliever the best possible product.</p>
                        </div>
                    </div>                     
                </div>
                <div class="max-w-screen-xl mx-auto " >
                    <div class="md:grid grid-cols-3 justify-between lg:px-36 gap-x-4">
                        <div class="mx-auto text-center pt-12 w-80 md:w-full  xl:px-12"><!--coluna-->
                            <img class="mx-auto pb-4 w-1/3" src="assets/imgs/bat_icons-03t.png" alt="">
                            <h1 class="text-lg text-gray-900 py-4">Internet of Things</h1>
                            <p class="py-2">Our batteries can be designed to integrate any IoT technology necessary. </p>
                        </div><!--coluna-->
                        <div class="mx-auto text-center pt-12 w-80 md:w-full  xl:px-12">
                            <img class="mx-auto pb-4 w-1/3" src="assets/imgs/bat_icons-02t.png" alt="">
                            <h1 class="text-lg text-gray-900 py-4">Made in Europe</h1>
                            <p class="py-2">Our batteries are safely designed and manufactured in Europe, next to you.</p>
                        </div><!--coluna-->
                        <div class="mx-auto text-center pt-12 w-80 md:w-full  xl:px-12">
                            <img class="mx-auto pb-4 w-1/3" src="assets/imgs/bat_icons-6-01.png" alt="">
                            <h1 class="text-lg text-gray-900 py-4">Certifications</h1>
                            <p class="py-2">Our batteries are are certified by leading laboratories in the industry.</p>
                        </div><!--coluna-->
                        
                    </div>                     
                </div>
            </div>   
<!--END-CINCO CARACTERÍSTICAS BATERIAS-->


<!--BMS-->
            <section class=" px-12 sm:px-0 bg-edm-blue3 pt-24 pb-6 ">
                <div class="relative md:grid grid-cols-2 md:max-w-screen-xl mx-auto lg:items-center justify-items-stretch" >
                    <div class=" md:pl-24  py-8 sm:py-0 text-base text-white">
                        <div class="text-7xl font-thin md:-ml-16 -mt-12 my-4 tracking-tight">bms_</div>
                        <p class="text-2xl mb-2 text-gray-200">Battery Management System</p>
                        <p class="text-gray-200">The battery management system (BMS) is the “brain” of a battery pack. 
                        The BMS is a set of electronics that monitors and manages all of the battery’s performance. 
                        It also keeps the battery from operating outside of its safety margins, increasing its longevity and protecting the users. 
                        </p>
                        <img x-intersect="$el.classList.add('fadeInLtR-class')" class="z-10  md:-ml-24"  src="assets/imgs/batteries_bms_2.png" alt="">
                    </div>
                    <img class="p-8 justify-self-center self-start" src="assets/imgs/batteries_bms_white.png" alt="">
                </div>                             
            </section>
<!--END - BMS-->

<!--PROJECT FORM-->
            <section class="relative z-10 bg-gray-200 py-12" >
                <div class="md:max-w-screen-xl mx-auto p-12 "  x-intersect="$el.classList.add('fadeUp-class')">
                    <h2 class="text-4xl py-2 text-gray-800">Tell us what you need </h2>
                    <h1 class="py-2 mb-8 text-gray-800">We promise to get back to you as soon as possible</h1>
                    <?php
                        include('batteries-form-en.html')
                    ?>
                    
                <div>
            </section>            
<!--END PROJECT FORM-->


            <div class="grid grid-cols-5">
                <div class="border-t-4 border-edm-red"></div>
                <div class="border-t-4 border-edm-orange"></div>
                <div class="border-t-4 border-edm-blue2"></div>
                <div class="border-t-4 border-edm-blue3"></div>
                <div class="border-t-4 border-y-edm-blue4"></div>
            </div>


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
                            <a href="contactos-en.php"><svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8  text-white " fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7l4-4m0 0l4 4m-4-4v18" />
                            </svg></a>
                        </div>
                        <h3 class="font-bold text-2xl text-center mt-8 text-black">
                            Contact us
                        </h3>
                        <p class="text-center mt-4">Send us a message, we promise to answer back as soon as we can. We might have the solution  for you.</p>
                        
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

