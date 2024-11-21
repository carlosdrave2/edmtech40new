<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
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

    <title>edmtech | Focus Areas</title>
    <link rel="icon" type="image/x-icon" href="assets/imgs/favicon-07-1-32x32.png">

    
</head>
<body x-data="{navbarOpen: false, scrolledFromTop: false}"  @scroll.window="window.pageYOffset > 60 ? scrolledFromTop = true : scrolledFromTop = false" class="font-sora font-normal text-sm w-full text-edm-gray1"> <!--comentado @scroll.window="window.pageYOffset > 60 ? scrolledFromTop = true : scrolledFromTop = false"-->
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
            <header class="bg-edm-blue1 py-24">
                <div class=" ">
                    <div class="md:flex md:h-[80vh] justify-center items-center">
                        <div class="flex basis-1/2 justify-end" >
                            <lottie-player class="md:-mr-24" src="https://assets6.lottiefiles.com/packages/lf20_ss0n5hmz.json" background="transparent"  speed="1"  style="width:600px; height:600px;" loop autoplay>
                            </lottie-player>
                        </div>
                        <div class="z-10 basis-1/2 pl-24 md:pl-0">
                            <h2 class="p-8  text-3xl text-white font-medium ">
                                <p>focus areas</p>
                            </h2>
                            <a href="#labs">
                                <div class="pl-4 border-l-4 border-l-edm-red bg-black mb-6"  x-intersect="$el.classList.add('fadeInRtL-class')">
                                    <img src="assets/imgs/logos_areas_labs_150px.png" alt="">
                                </div>
                            </a>
                            <a href="#industry">
                                <div class="pl-4 border-l-4 border-l-edm-orange bg-black mb-6" x-intersect="$el.classList.add('fadeInRtL-class')">
                                    <img src="assets/imgs/logos_areas_industry_150px.png" alt="">
                                </div>
                            </a>
                            <a href="#smartcities">
                                <div class="pl-4 border-l-4 border-l-edm-blue2 bg-black mb-6" x-intersect="$el.classList.add('fadeInRtL-class')">
                                    <img src="assets/imgs/logos_areas_smartcities_150px.png" alt="">
                                </div>
                            </a>
                            <a href="#mobility">
                                <div class="pl-4 border-l-4 border-l-edm-blue4 bg-black mb-6" x-intersect="$el.classList.add('fadeInRtL-class')">
                                    <img src="assets/imgs/logos_areas_mobility_150px.png" alt="">
                                </div>
                            </a>
                            <a href="#baterias">
                                <div class="pl-4 border-l-4 border-l-edm-blue3 bg-black mb-6" x-intersect="$el.classList.add('fadeInRtL-class')">
                                    <img src="assets/imgs/logos_areas_batteries_150px.png" alt="">
                                </div>
                            </a>
                        </div>
                        
                    </div>                   
                </div>              
            </header>
<!--END - HEADER-->
            <section>
                <div id="labs">
                    <div class="md:max-w-screen-lg  mx-auto md:pb-24 pb-12  pt-36">
                        <lottie-player  class="h-96  md:h-auto md:-mt-36 -mt-12" x-intersect="$el.classList.add('fadeUp-class')" src="https://assets6.lottiefiles.com/packages/lf20_vdxsxgjw.json" background="transparent"  speed="1"  loop autoplay>
                        </lottie-player>
                        <h1 class="md:text-9xl text-8xl pl-12 font-extralight md:-mt-36 tracking-tighter text-gray-500" x-intersect="$el.classList.add('fadeInLtR-class')">labs</h1>
                    </div>
                    <div class="h-[80vh] bg-cover relative bg-fixed" style="background-image: url(assets/imgs/areas_labs_cover.webp)" >
                        <div class="md:max-w-screen-xl mx-auto flex md:justify-end" x-intersect="$el.classList.add('fadeUp-class')">
                            <div class="lg:w-1/3 md:w-1/2 border-t-4 border-edm-red bg-gray-900/50 text-gray-200 text-base p-12 md:-mt-12 m-12 ">
                                <img src="assets/imgs/logos_areas_labs.png" alt="">
                                <p class="pt-2 leading-relaxed">Our company was founded on First Principles technological innovation, and the need to question old premises. Before we ask "Why?", we ask "Why not?".
                                </br>edm.labs is the start of every project. It's the lab where we ask questions, explore and quickly iterate, intersecting knowledge on the areas of electronics, design and mechanics.</p>
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-5">
                        <div class="border-t-4 border-edm-red"></div>
                        <div class="border-t-4 border-edm-orange"></div>
                        <div class="border-t-4 border-edm-blue2"></div>
                        <div class="border-t-4 border-edm-blue3"></div>
                        <div class="border-t-4 border-edm-blue4"></div>
                    </div>
                </div>

                <div id="industry">
                    <div class="md:max-w-screen-lg  mx-auto md:pb-24 pb-12  pt-36">
                        <lottie-player  class="h-96  md:h-auto md:-mt-24 " x-intersect="$el.classList.add('fadeUp-class')" src="https://assets8.lottiefiles.com/packages/lf20_3twpspwf.json" background="transparent"  speed="1"  loop autoplay>
                        </lottie-player>
                        <h1 class="md:text-9xl text-7xl pl-12 font-extralight md:-mt-36 tracking-tighter text-gray-500" x-intersect="$el.classList.add('fadeInLtR-class')">industry</h1>
                    </div>
                    <div class="h-[80vh] bg-cover relative bg-fixed" style="background-image: url(assets/imgs/areas_industry_cover.webp)" >
                        <div class="md:max-w-screen-xl mx-auto flex md:justify-end" x-intersect="$el.classList.add('fadeUp-class')">
                            <div class="lg:w-1/3 md:w-1/2 border-t-4 border-edm-orange bg-gray-900/50 text-gray-200 text-base p-12 md:-mt-12 m-12 ">
                                <img src="assets/imgs/logos_areas_industry.png" alt="">
                                <p class="pt-2 leading-relaxed">Our connection to industries and manufacturing is carved in our DNA. We speak the same language, face the same challenges and share successes.</br>
                                    edm.industry is the branch that runs projects directly connected to the manufacturing industry. These projects are always unique with specific demands and goals.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div id="smartcities">
                    <div class="grid grid-cols-5">
                        <div class="border-t-4 border-edm-red"></div>
                        <div class="border-t-4 border-edm-orange"></div>
                        <div class="border-t-4 border-edm-blue2"></div>
                        <div class="border-t-4 border-edm-blue3"></div>
                        <div class="border-t-4 border-edm-blue4"></div>
                    </div>

                    <div class="md:max-w-screen-lg  mx-auto md:pb-24 pb-12  pt-36">
                        <lottie-player  class="h-96  md:h-auto md:-mt-24 " x-intersect="$el.classList.add('fadeUp-class')" src="https://assets9.lottiefiles.com/packages/lf20_kjvoj449.json" background="transparent"  speed="1"  loop autoplay>
                        </lottie-player>
                        <h1 class="md:text-8xl text-6xl pl-12 font-extralight md:-mt-36 tracking-tighter text-gray-500" x-intersect="$el.classList.add('fadeInLtR-class')">smartcities</h1>
                    </div>
                    <div class="h-[80vh] bg-cover relative bg-fixed" style="background-image: url(assets/imgs/areas_smartcities_cover.jpg)" >
                        <div class="md:max-w-screen-xl mx-auto flex md:justify-end" x-intersect="$el.classList.add('fadeUp-class')">
                            <div class="lg:w-1/3 md:w-1/2 border-t-4 border-edm-blue2 bg-gray-900/50 text-gray-200 text-base p-12 md:-mt-12 m-12 ">
                                <img src="assets/imgs/logos_areas_smartcities.png" alt="">
                                <p class="pt-2 leading-relaxed">Cities are growing more alive each day. The partnerships we have been developing with Municipalities and other entities over the years have the ultimate goal of improving the life quality of its citizens.</br>
                                    edm.smartcities projects have a lasting and positive impact on everyday lives.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div id="mobility">
                    <div class="grid grid-cols-5">
                        <div class="border-t-4 border-edm-red"></div>
                        <div class="border-t-4 border-edm-orange"></div>
                        <div class="border-t-4 border-edm-blue2"></div>
                        <div class="border-t-4 border-edm-blue3"></div>
                        <div class="border-t-4 border-edm-blue4"></div>
                    </div>

                    <div class="md:max-w-screen-lg  mx-auto md:pb-24 pb-12 pt-36">
                        <lottie-player  class="h-96  md:h-auto md:-mt-24 " x-intersect="$el.classList.add('fadeUp-class')" src="https://assets1.lottiefiles.com/packages/lf20_qnn12hco.json" background="transparent"  speed="1"  loop autoplay>
                        </lottie-player>
                        <h1 class="md:text-8xl text-6xl pl-12 font-extralight md:-mt-36 tracking-tighter text-gray-500" x-intersect="$el.classList.add('fadeInLtR-class')">mobility</h1>
                    </div>
                    <div class="h-[80vh] bg-cover relative bg-fixed" style="background-image: url(assets/imgs/areas_mobility_cover.jpg)" >
                        <div class="md:max-w-screen-xl mx-auto flex md:justify-end" x-intersect="$el.classList.add('fadeUp-class')">
                            <div class="lg:w-1/3 md:w-1/2 border-t-4 border-edm-blue4 bg-gray-900/50 text-gray-200 text-base p-12 md:-mt-12 m-12 ">
                                <img src="assets/imgs/logos_areas_mobility.png" alt="">
                                <p class="pt-2 leading-relaxed">Urban mobility projects are complex multidisciplinary challenges which require the seemless coordination of multiples partners. Throughout the years EDMTECH has developed a network of partnerships and know-how which is able to successfully implement environmentally friendly complex mobility system, as you can see in our Case Studies section.</br>
                                    edm.mobility has successfully implemented such projects in numerous cities and those numbers keep growing YOY.</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div id="baterias">
                    <div class="grid grid-cols-5">
                        <div class="border-t-4 border-edm-red"></div>
                        <div class="border-t-4 border-edm-orange"></div>
                        <div class="border-t-4 border-edm-blue2"></div>
                        <div class="border-t-4 border-edm-blue3"></div>
                        <div class="border-t-4 border-edm-blue4"></div>
                    </div>

                    <div class="md:max-w-screen-lg  mx-auto md:pb-24 pb-12 pt-36">
                        <lottie-player  class="h-96  md:h-auto md:-mt-24 " x-intersect="$el.classList.add('fadeUp-class')" src="https://assets7.lottiefiles.com/packages/lf20_gtt4jaw5.json" background="transparent"  speed="1"  loop autoplay>
                        </lottie-player>
                        <h1 class="md:text-8xl text-6xl pl-12 font-extralight md:-mt-36 tracking-tighter text-gray-500" x-intersect="$el.classList.add('fadeInLtR-class')">batteries</h1>
                    </div>
                    <div class="h-[80vh] bg-cover relative bg-fixed" style="background-image: url(assets/imgs/areas_batteries_cover.jpg)" >
                        <div class="md:max-w-screen-xl mx-auto flex md:justify-end" x-intersect="$el.classList.add('fadeUp-class')">
                            <div class="lg:w-1/3 md:w-1/2 border-t-4 border-edm-blue3 bg-gray-900/50 text-gray-200 p-12 md:-mt-12 m-12 ">
                                <img src="assets/imgs/logos_areas_batteries.png" alt="">
                                <p class="pt-2 leading-relaxed text-base">edm.batteries develops and produces autonomously batteries with different specs and end-goals.</br>
                                    The development and production of custom batteries opens the doors to many innovative solutions. They are becoming the ideal solution to countless systems, whether in the areas of mobility, industry, smart cities, etc.
                                </p>
                                <a href="baterias-en.php">
                                    <button class="bg-edm-blue3 text-white px-4 py-2 mt-8 flex" >know more
                                        <svg xmlns="http://www.w3.org/2000/svg" class="pl-2 h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                                        </svg>
                                    </button>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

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
                            <a href="baterias-en.php"><svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8  text-white " fill="none" viewBox="0 0 24 24" stroke="currentColor">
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

<!--PATROCÍNIOS-->
            <section class="relative z-10 bg-white ">
            <?php
                    include('apoios-en.html')
                ?>

            </section>
<!--END-PATROCÍNIOS-->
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

