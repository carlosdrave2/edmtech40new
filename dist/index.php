<?php
    include('submit-batteries.php')
?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Desenvolvemos e p+roduzimos soluções de storage de energia à medida para Mobilidade Leve, Smart Cities e Indústria.">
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

        .img-clipped{ clip-path: polygon(3% 14%, 13% 8%, 92% 8%, 92% 81%, 72% 91%, 3% 91%);  }

        .closed {
            color: rgb(7 89 133);
            font-size: 1.5rem;
        }
        
        .hidden-icon {
            display: none;
        }

        [x-cloak] { display: none !important; }
    </style>


    <title>edmtech | Baterias</title>
    <link rel="icon" type="image/x-icon" href="assets/imgs/favicon-07-1-32x32.png">
    
</head>
<body   x-data="{navbarOpen: false, scrolledFromTop: false, isModalOpen: false}"  
        @scroll.window="window.pageYOffset > 60 ? scrolledFromTop = true : scrolledFromTop = false" 
        class="font-sora font-normal text-sm w-full text-gray-900"
        x-on:keydown.escape="isModalOpen=false"> <!--comentado @scroll.window="window.pageYOffset > 60 ? scrolledFromTop = true : scrolledFromTop = false"-->
    <div class="relative z-1 min-h-screen bg-white">

<!--MENU-->
        <div class="fixed w-screen bg-black bg-opacity-0 z-50 transition duration-100" :class="{'bg-opacity-50': scrolledFromTop}" > <!--navigation full width   :class="{'h-24': !scrolledFromTop, 'h-12': scrolledFromTop}"-->
        <?php
                include("menu.html")
            ?>
        </div>
<!--END - MENU-->

        <main class="relative z-10 bg-white ">
<!--HEADER-->
            <header class="z-0 relative flex  h-screen justify-center overflow-hidden items-center"><!-- -mt-16 -->
                <div class="max-w-screen-xl mx-auto z-30 "> 
                        
                    <section class=" " > <!--border-8 border-red-600  -->
                        <div class="md:max-w-screen-xl mx-auto md:grid grid-cols-3 px-12 md:px-36"> <!-- border-8 border-blue-600-->
                            <div class="text-white col-span-2">
                                <!-- border-8 border-green-600 -->
                                <p class="text-4xl md:text-6xl font-semibold pr-6 ">
                                    We tailor tech and energy for you.
                                </p>
                                <p class="text-2xl py-8 leading-relaxed">
                                    Our <span class="underline-6-black">fullstack engineering</span> integrates electronics and mechanical development for an exclusive solution.</br>
                                    Our <span class="underline-6-black">production line brings</span> it into reality.
                                </p>
                                <button class=" text-white text-xl bg-black px-4 py-2 mt-10 flex w-max" 
                                    @click="isModalOpen = true">
                                    ver video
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
                                <svg @click="isModalOpen=false" xmlns="http://www.w3.org/2000/svg" class="h-8 w-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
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

<!---APRESENTAÇÃO EMPRESA-->
            <section >
                <div class="relative z-10 md:grid grid-cols-2 max-w-screen-xl mx-auto px-8 -mt-4" >
                    <div class="lg:px-12" x-intersect="$el.classList.add('fadeInLtR-class')" >
                        <img class="shadow-[0_20px_30px_-20px_rgba(0,0,0,0.5)]" src="assets/imgs/home_building_edmtech.webp" />
                    </div>
                    <div>
                        <div x-data="{ openTab: 1 }" class=" md:pl-4 md:pr-12 mt-16">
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
                <div class="relative max-w-screen-xl mx-auto -mt-16 pb-24 px-8 z-0">
                    <img src="assets/imgs/home_map_edmtech.webp" alt="worldmap" x-intersect="$el.classList.add('fadeGrowUp-class')"/>
                    <div class="flex -mt-12 justify-center items-center">
                        <div class="w-4 h-4 bg-sky-400 rounded-full"> </div>
                        <div class="font-medium text-black text-xl text-center ml-2"> edmtech technological footprint</div>
                    </div>
                </div>
            </section>
<!---END APRESENTAÇÃO EMPRESA-->


<!---APRESENTAÇÃO 3 TIPOS DE BATERIAS-->
            <section class="bg-gradient-to-r from-sky-200 via-sky-400 to-sky-700 text-white">
                <div class="relative md:grid grid-cols-2 gap-x-12 max-w-screen-xl mx-auto items-center">
                    <div class="pl-12 md:pl-12 py-24">
                        <div class="py-4">
                            <div class="flex flex-row items-center cursor-pointer " onclick="toggleSection('section1')">
                                <svg id="icon-section1" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px"
                                    viewBox="0 0 40 40" style="enable-background:new 0 0 40 40;" xml:space="preserve" class="h-9 w-9 stroke-edm-blue3 flex-shrink-0 stroke-2">
                                    <style type="text/css">
                                        .st0{fill:none;stroke-miterlimit:10; }
                                    </style>
                                    <polyline class="st0" points="36.9,2.9 36.9,36.9 2.9,36.9"/>
                                    <line class="st0" x1="2.9" y1="2.9" x2="36.9" y2="36.9"/>
                                </svg>
                                <p class="text-white text-5xl ml-2">e-bike batteries</p>
                            </div>
                            <div id="section1" class="mt-4 pl-12">
                                    <p class="text-white mt-4 text-lg leading-relaxed">
                                            We are based at one of the biggest manufacturing bike hubs in Europe, near Águeda, reponsible for the production of millions of bikes per year, for dozens of international brands, <a class="text-edm-blue2 underline underline-offset-4" href="https://ec.europa.eu/eurostat/web/products-eurostat-news/w/ddn-20230914-1"> acording with the Eurostat.</a>
                                    </p>
                                <button class="text-white text-xl bg-edm-blue3 px-4 py-2 mt-6 mb-6 flex w-max" @click="isModalOpen = true">
                                    learn more
                                    <svg xmlns="http://www.w3.org/2000/svg" class="pl-2 h-8 w-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                        <div class="py-4 border-y border-dashed border-edm-blue2">
                            <div class="flex flex-row items-top cursor-pointer " onclick="toggleSection('section2')">
                                <svg id="icon-section2" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px"
                                    viewBox="0 0 40 40" style="enable-background:new 0 0 40 40;" xml:space="preserve" class="h-9 w-9 stroke-edm-orange stroke-2 flex-shrink-0 hidden">
                                    <style type="text/css">
                                        .st0{fill:none;stroke-miterlimit:10; }
                                    </style>
                                    <polyline class="st0" points="36.9,2.9 36.9,36.9 2.9,36.9"/>
                                    <line class="st0" x1="2.9" y1="2.9" x2="36.9" y2="36.9"/>
                                </svg>
                                <p class="text-white text-5xl closed ml-2">industrial vehicles batteries</p>
                            </div>
                            <div id="section2" class="mt-4 pl-12 hidden">
                                <p class="text-white mt-4 text-lg leading-relaxed">
                                        We are based at one of the biggest manufacturing bike hubs in Europe, near Águeda, reponsible for the production of millions of bikes per year, for dozens of international brands, <a class="text-edm-blue3 underline underline-offset-4" href="https://ec.europa.eu/eurostat/web/products-eurostat-news/w/ddn-20230914-1"> acording with the Eurostat.</a>
                                </p>
                                <button class="text-white text-xl bg-edm-orange px-4 py-2 mt-6 mb-6 flex w-max" @click="isModalOpen = true">
                                    learn more
                                    <svg xmlns="http://www.w3.org/2000/svg" class="pl-2 h-8 w-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                        <div class="py-4">
                            <div class="flex flex-row items-center cursor-pointer " onclick="toggleSection('section3')">
                                <svg id="icon-section3" version="1.1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px"
                                    viewBox="0 0 40 40" style="enable-background:new 0 0 40 40;" xml:space="preserve" class="h-9 w-9 stroke-edm-blue2 stroke-2 flex-shrink-0 hidden">
                                    <style type="text/css">
                                        .st0{fill:none;stroke-miterlimit:10; }
                                    </style>
                                    <polyline class="st0" points="36.9,2.9 36.9,36.9 2.9,36.9"/>
                                    <line class="st0" x1="2.9" y1="2.9" x2="36.9" y2="36.9"/>
                                </svg>
                                <p class="text-white text-5xl closed ml-2">residential storage</p>
                            </div>
                            <div id="section3" class="mt-4 pl-12 hidden">
                                <p class="text-white mt-4 text-lg leading-relaxed">
                                    We are based at one of the biggest manufacturing bike hubs in Europe, near Águeda, reponsible for the production of millions of bikes per year, for dozens of international brands, <a class="text-edm-blue3 underline underline-offset-4" href="https://ec.europa.eu/eurostat/web/products-eurostat-news/w/ddn-20230914-1"> acording with the Eurostat.</a>
                                </p>
                                <button class="text-white text-xl bg-edm-blue2 px-4 py-2 mt-6 mb-6 flex w-max" @click="isModalOpen = true">
                                    learn more
                                    <svg xmlns="http://www.w3.org/2000/svg" class="pl-2 h-8 w-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>
                    <div class="flex items-center justify-center z-10 relative h-full " x-intersect="$el.classList.add('fadeInRtL-class')">
                        <div id="carousel-section1" class="imageCarousel relative w-full h-full">
                            <img class="absolute inset-0 w-full h-full object-cover transition-opacity duration-1000 ease-in-out" src="assets/imgs/2148225885.jpg" alt="Image 1">
                            <img class="absolute inset-0 w-full h-full object-cover transition-opacity duration-1000 ease-in-out opacity-0" src="assets/imgs/21482258856.png" alt="Image 2">
                        </div>
                        <div id="carousel-section2" class="imageCarousel relative hidden w-full h-full">
                            <img class="absolute inset-0 w-full h-full object-cover transition-opacity duration-1000 ease-in-out" src="assets/imgs/b624d7c72e3118d45767d9bb8b1a039f.png " alt="Image 3">
                            <img class="absolute inset-0 w-full h-full object-cover transition-opacity duration-1000 ease-in-out opacity-0" src="assets/imgs/pexels-aan-amrin-383798812-14998735copy.jpg" alt="Image 4">
                        </div>
                        <div id="carousel-section3" class="imageCarousel relative hidden w-full h-full">
                            <img class="absolute inset-0 w-full h-full object-cover transition-opacity duration-1000 ease-in-out" src="assets/imgs/RS_1.png" alt="Image 5">
                            <img class="absolute inset-0 w-full h-full object-cover transition-opacity duration-1000 ease-in-out opacity-0" src="assets/imgs/RS_2.png" alt="Image 6">
                        </div>
                    </div>
                </div>
            </section>

<!---FIM APRESENTAÇÃO 3 TIPOS DE BATERIAS-->

    

<!--7 CARACTERÍSTICAS BATERIAS-->
            <div class="pb-24 md:px-12 pt-12 -mt-8">
                <div class=" max-w-screen-xl mx-auto" >
                    <div class="md:grid grid-cols-2 justify-between lg:px-64  gap-x-4 ">
                        <div class="mx-auto text-center pt-12 w-80  xl:px-12" x-intersect="$el.classList.add('fadeUp-class')"><!--coluna-->
                            <img class="mx-auto pb-4 " src="assets/imgs/bat_icons-23.png" alt="">
                            <h1 class="text-lg text-gray-900 py-4 font-semibold">Baterias Customizadas</h1>
                            <p class="py-2">A EDMTECH produz baterias de lítio totalmente custumozáveis e adaptadas às necessidades do cliente.</p>
                        </div><!--coluna-->
                        <div class="mx-auto text-center pt-12 w-80 xl:px-12"  x-intersect="$el.classList.add('fadeUp-class')">
                            <img class="mx-auto pb-4 " src="assets/imgs/bat_icons-24.png" alt="">
                            <h1 class="text-lg text-gray-900 py-4 font-semibold">A Melhores Marcas</h1>
                            <p class="py-2">Utilizamos as melhores marcas na produção das baterias que necessita.</p>
                        </div><!--coluna-->
                    </div>                     
                </div>
                <div class="max-w-screen-xl mx-auto " >
                    <div class="md:grid grid-cols-3 justify-between lg:px-36 gap-x-4">
                        <div class="mx-auto text-center pt-12 w-80  xl:px-12"  x-intersect="$el.classList.add('fadeUp-class')"><!--coluna-->
                            <img class="mx-auto pb-4 w-1/3" src="assets/imgs/bat_icons-03t.png" alt="">
                            <h1 class="text-lg text-gray-900 py-4 font-semibold">Internet of Things</h1>
                            <p class="py-2">As nossas baterias podem integrar qualquer tipo de tecnologia IoT necessária.</p>
                        </div><!--coluna-->
                        <div class="mx-auto text-center pt-12 w-80  xl:px-12"  x-intersect="$el.classList.add('fadeUp-class')">
                            <img class="mx-auto pb-4 w-1/3" src="assets/imgs/bat_icons-02t.png" alt="">
                            <h1 class="text-lg text-gray-900 py-4 font-semibold">Made in Europe</h1>
                            <p class="py-2">As nossas baterias são projectadas e fabricadas na Europa, próximas de si, com segurança.</p>
                        </div><!--coluna-->
                        <div class="mx-auto text-center pt-12 w-80  xl:px-12"  x-intersect="$el.classList.add('fadeUp-class')">
                            <img class="mx-auto pb-4 w-1/3" src="assets/imgs/bat_icons-6-01.png" alt="">
                            <h1 class="text-lg text-gray-900 py-4 font-semibold">Certificações </h1>
                            <p class="py-2">As nossas baterias são certificadas por laboratórios de referência para os mais variados mercados.</p>
                        </div><!--coluna-->
                    </div>                     
                </div>
                <div class=" max-w-screen-xl mx-auto" >
                    <div class="md:grid grid-cols-2 justify-between lg:px-64 p-x-4  ">
                        <div class="mx-auto text-center pt-12 w-80 xl:px-12"  x-intersect="$el.classList.add('fadeUp-class')">
                            <img class="mx-auto pb-4 " src="assets/imgs/service.png" alt="">
                            <h1 class="text-lg text-gray-900 py-4 font-semibold">Serviço Pós-Venda</h1>
                            <p class="py-2">Utilizamos as melhores marcas na produção das baterias que necessita.</p>
                        </div><!--coluna-->
                        <div class="mx-auto text-center pt-12 w-80 xl:px-12"  x-intersect="$el.classList.add('fadeUp-class')">
                            <img class="mx-auto pb-4 " src="assets/imgs/bat_icons-25.png" alt="">
                            <h1 class="text-lg text-gray-900 py-4 font-semibold">Controlo da Qualidade</h1>
                            <p class=" py-2">Fazemos um Controlo de Qualidade de 100% das peças que saiem das nossas instalações.</p>
                        </div>
                    </div>                     
                </div>
            </div>   
<!--END-CINCO CARACTERÍSTICAS BATERIAS-->



<!--3 TIPOS DE BATERIAS-->
            <section class="md:grid grid-cols-3 h-auto ">
                <a href="baterias-ev-lev">
                    <div class="relative w-full bg-center bg-contain  bg-no-repeat bg-[url('assets/imgs/ES_1.jpg')] overflow-hidden" style="padding-bottom: 100%;">
                        <div class="absolute inset-0 flex flex-col items-center justify-center text-2xl font-semibold text-white md:hover:bg-edm-blue4/70 md:bg-transparent bg-edm-blue4/70">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16  text-white rotate-45 mb-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M8 7l4-4m0 0l4 4m-4-4v18" />
                            </svg>    
                            <p>Veículos Elétricos</p>
                            <p>Mobilidade Ligeira</p>
                        </div>
                    </div>
                </a>
                <a href="baterias-industrial">
                    <div class="relative w-full bg-center bg-cover  bg-no-repeat bg-[url('assets/imgs/pexels-aan-amrin-383798812-14998735copycopy.jpg')] overflow-hidden" style="padding-bottom: 100%;">
                        <div class="absolute inset-0 flex flex-col items-center justify-center text-2xl font-semibold text-white md:hover:bg-edm-orange/70 md:bg-transparent bg-edm-orange/70">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16  text-white rotate-45 mb-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M8 7l4-4m0 0l4 4m-4-4v18" />
                            </svg>  
                            <p>Baterias para</p> 
                            <p>Veículos Industriais</p>
                        </div>
                    </div>
                </a>
                <a href="baterias-residencial">
                    <div class="relative w-full bg-center bg-cover  bg-no-repeat bg-[url('assets/imgs/RS_1.png')] overflow-hidden" style="padding-bottom: 100%;">
                        <div class="absolute inset-0 flex flex-col items-center justify-center text-2xl font-semibold text-white md:hover:bg-edm-blue2/70 md:bg-transparent bg-edm-blue2/70">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16  text-white rotate-45 mb-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M8 7l4-4m0 0l4 4m-4-4v18" />
                            </svg>  
                            <p>Baterias Residenciais</p>
                        </div>
                    </div>
                </a>
            </section>
<!--END 3 TIPOS DE BATERIAS-->


<!--PROJECT FORM-->
            <section class="relative z-10 bg-gray-200 py-12" >
                <div class="md:max-w-screen-xl mx-auto p-12 "  x-intersect="$el.classList.add('fadeUp-class')">
                <h2 class="text-4xl py-2 text-gray-800">Diga-nos o que precisa </h2>
                    <h1 class="py-2 mb-8 text-gray-800">Prometemos ser breves na resposta</h1>
                    <?php
                        include('batteries-form.html')
                    ?>
                </div>
            </section>            
<!--END PROJECT FORM-->

<!--CONTACTOS-->

            <section class="relative z-10 bg-white " >
                <div class="md:max-w-screen-xl mx-auto md:grid grid-cols-2 ">
                    <div class="pl-24 pt-28 md:pt-12 pr-12">
                        <p class="text-2xl font-light text-black">Entre em contacto connosco, prometemos ser breves na resposta</p>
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
                                <p class="text-md pl-2 mt-px">(+351) 234 728 345 &ensp; :: Chamada para Rede Fixa ::</p>
                            </li>
                        </ul>
                    </div>
                    <div class="mx-12 md:ml-0 lg:mr-36 bg-edm-blue3 md:-mt-8 mt-12 p-12" x-intersect="$el.classList.add('fadeUp-class')"> <!--email form-->
                        <?php
                            include('contact-form.html')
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

<!--END OF CONTACTOS-->


            <div class="grid grid-cols-5">
                <div class="border-t-4 border-edm-red"></div>
                <div class="border-t-4 border-edm-orange"></div>
                <div class="border-t-4 border-edm-blue2"></div>
                <div class="border-t-4 border-edm-blue3"></div>
                <div class="border-t-4 border-y-edm-blue4"></div>
            </div>





        </main>
    </div>
<!--FOOTER-->
    <?php
        include('footer.php')
    ?>
<!--END-FOOTER-->
    
<!--SCRIPTS-->


 <script src="scripts.js"></script> 
</body>
</html>

