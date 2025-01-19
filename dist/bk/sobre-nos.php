<?php
    include('submit.php')
?>

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Desenvolvemos tecnologia e energia à medida na interseção entre Mobilidade Leve, Smart Cities, Baterias e Indústria.">
    <link href="output.css" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/swiper@7/swiper-bundle.min.css"/>
    <script src="https://unpkg.com/swiper@7/swiper-bundle.min.js"></script>
    <script src="https://unpkg.com/@lottiefiles/lottie-player@latest/dist/lottie-player.js"></script>
    <script defer src="https://unpkg.com/@alpinejs/intersect@3.x.x/dist/cdn.min.js"></script>
    <script defer src="https://unpkg.com/alpinejs@3.7.0/dist/cdn.min.js"></script>
    <!-- <script src="https://www.google.com/recaptcha/api.js" async defer></script>-->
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
                include("menu.html")
            ?>
        </div>
<!--END - MENU-->
        <main class="relative z-10 bg-white ">
<!--HEADER-->
            <header class="z-0 relative flex  h-screen items-center justify-center overflow-hidden "><!-- -mt-16 -->
                <div class="max-w-screen-xl mx-auto z-30 p-20"> <!---->
                    <h2 class="text-xl sm:text-3xl lg:text-4xl text-white font-medium  mx-24 lg:pr-48">
                        <p>Criamos soluções tecnológicas e energéticas à sua medida.</p></br>
                        <p>O nosso desenvolvimento de engenharia fullstack integra as áreas de electrónica e mecânica numa solução exclusiva. </br>
                        A nossa produção torna-a realidade.
                    </p>
                    </h2>
                    <button class=" text-white text-xl bg-black px-4 py-2 mt-10 flex w-max ml-24" 
                                    @click="isModalOpen = true">
                                    ver video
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
                <div class="relative z-10 md:grid grid-cols-2 max-w-screen-xl mx-auto px-8" >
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
                <div class="relative max-w-screen-xl mx-auto -mt-64 pb-24 px-8 z-0 flex justify-end ">
                    <img class="w-2/5 " src="assets/imgs/map2.png" alt="worldmap" x-intersect="$el.classList.add('fadeGrowUp-class')"/>
                </div>
            </section>
<!---END APRESENTAÇÃO EMPRESA-->

<!--AREAS DE ATUAÇÃO-->
            <section class="bg-edm-blue1 ">
                <div class="md:max-w-screen-xl mx-auto md:grid grid-cols-2  justify-center items-center"" >
                    <div class="flex basis-1/2 justify-end lg:-mr-36">
                        <lottie-player class="align-right" src="https://assets6.lottiefiles.com/packages/lf20_ss0n5hmz.json" background="transparent"  speed="1"  style="width: 700px; height: 700px;" loop autoplay>
                        </lottie-player>
                    </div>
                    <div>
                        <!--accordion section-->
                        <div class="flex justify-left">
                            <div class="mr-8 pl-8 md:pl-0 text-white">
                                <h1 class="font-medium max-w-xl mx-auto pb-4 text-3xl">áreas de atuação</h1>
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
                                                        <p>Na génese da edm está a inovação tecnológica, a criatividade, e o desafio de questionar as premissas atuais.
                                                        Antes de perguntarmos “Porquê?”, perguntamos “Porque não?”.</p>
                                                        <p>A edm.labs é o início de quase todos os projectos, é o nosso laboratório onde rapidamente cruzamos os nossos saberes nas áreas da electrónica, mecânica e design.</p>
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
                                                        <p>A ligação da edm à indústria é incontornável. Falamos a mesma língua, enfrentamos os mesmos desafios e partilhamos as vitórias.</p>
                                                        <p>A edm.industry é o braço da edm que gere os projectos directamente ligados à indústria, projectos que têm sempre necessidades e exigências específicas, e objectivos únicos.</p>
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
                                                        <p>As cidades são organizações cada vez mais vivas.
                                                            As parcerias que a edm tem desenvolvido com câmaras e outras entidades, têm como objectivo melhorar a qualidade de vida dos nossos cidadãos.</p>
                                                        <p>Os projectos edm.smartcities são projectos inovadores, com um impacto enorme no nosso dia-a-dia.</p>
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
                                                        <p>Os projectos de mobilidade urbana são projectos multidisciplinares, complexos, com múltiplos parceiros.
                                                            Ao longo dos anos, a edm tem desenvolvido uma rede de parceiros e know-how capaz de implementar com sucesso sistemas de mobilidade eficazes e amigas do ambiente.</p>
                                                        <p>A edm.mobility tem já projectos implementados com sucesso em várias cidades, e esse número continua a crescer.</p>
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
                                                        <p>A edm.batteries desenvolve e produz de forma autónoma baterias com as mais variadas especificações.</p>
                                                            <p> O desenvolvimento e produção de baterias customizadas abre portas a muitas soluções inovadoras e, a cada dia, apresenta-se como uma solução ideal para inúmeros sistemas, quer seja nas áreas da mobilidade, indústria, smart cities, etc.</p>
                                                    </div>
                                                </div>
                                            </li>
                                        </ul>
                                    </div>
                            </div>
                        </div>
                        <a href="casos_estudo.php">
                            <button class="bg-edm-red text-white px-4 py-2 mt-16 flex ml-8" >saber mais
                                <svg xmlns="http://www.w3.org/2000/svg" class="pl-2 h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                                </svg>
                            </button>
                        </a>
                    </div>
                </div>
                <div class="transform translate-y-8">
                    <div class=" md:grid grid-cols-5 gap-x-4 justify-center lg:px-24 px-4">
                        <div class="mx-auto w-max md:w-auto mt-10 md:mt-0" x-intersect="$el.classList.add('fadeUp-class')">
                            <img src="assets/imgs/logos_areas_labs.png" alt="" class="py-p w-48 ">
                            <img src="assets/imgs/home_labs_AA_300x300.jpg" alt="" class="border-t-4 border-edm-red">
                        </div>
                        <div class="mx-auto w-max md:w-auto mt-10 md:mt-0" x-intersect="$el.classList.add('fadeUp-class')">
                            <img src="assets/imgs/logos_areas_industry.png" alt="" class="py-p w-48 ">
                            <img src="assets/imgs/home_industry_AA-300x300.jpg" alt="" class="border-t-4 border-edm-orange">
                        </div>
                        <div class="mx-auto w-max md:w-auto mt-10 md:mt-0" x-intersect="$el.classList.add('fadeUp-class')">
                            <img src="assets/imgs/logos_areas_smartcities.png" alt="" class="py-p w-48 ">
                            <img src="assets/imgs/home_smartcities_AA_300x300.jpg" alt="" class="border-t-4 border-edm-blue2">
                        </div>
                        <div class="mx-auto w-max md:w-auto mt-10 md:mt-0" x-intersect="$el.classList.add('fadeUp-class')">
                            <img src="assets/imgs/logos_areas_mobility.png" alt="" class="py-p w-48 ">
                            <img src="assets/imgs/home_mobility_AA_300x300.jpg" alt="" class="border-t-4  border-edm-blue4">
                        </div>
                        <div class="mx-auto w-max md:w-auto mt-10 md:mt-0" x-intersect="$el.classList.add('fadeUp-class')">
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
                        <div class="font-semibold text-3xl  pt-4 text-black">desenvolvimento</div>
                        <div class=" pt-4">A avaliação do estado da arte é essencial nesta fase de um projecto. É necessário avaliar a concorrência, e fazer um benchmarking. O bom resultado desta fase resulta de uma profunda avaliação das hipóteses de solução de forma a delimitar os riscos e definir os  os objectivos do caderno de encargos.
                            Uma boa resposta resulta de uma boa pergunta.</div>
                        <div class="pt-4">Entre em contacto com o nosso  <a href="mailto:dev@edmtech.pt" class="text-edm-blue3 font-bold">departamento de desenvolvimento</a></div>

                    </div>
                    <div x-intersect="$el.classList.add('fadeInRtL-class')">
                        <img class="mt-8 md:mt-0" src="assets/imgs/home_work_dev.jpg" alt="" >
                    </div>
                </div>
                <div class="md:grid grid-cols-2 gap-x-2 md:max-w-screen-xl mx-auto md:my-48 my-36 md:pl-52" >
                    <div class="px-4 -mt-8">
                        <div class="text-9xl font-thin md:-ml-24 text-black">02_</div>
                        <div class="font-semibold text-3xl  pt-4 text-black">produção</div>
                        <div class=" pt-4">A edmtech conta agora com uma linha produção própria de vários produtos, e continua a expandir a sua capacidade. Este objectivo surgiu com a necessidade de controlar todos os aspetos dos desenvolvimento, e optimizar custos. Além da produção in-house, a edmtech conta com uma lista significativa de parceiros capazes de responder às mais variadas necessidades do mercado.</div>
                        <div class="pt-4">Entre em contacto com o nosso  <a href="mailto:prod@edmtech.pt" class="text-edm-blue3 font-bold">departamento de produção</a></div>

                    </div>
                    <div x-intersect="$el.classList.add('fadeInRtL-class')">
                        <img class="mt-8 md:mt-0" src="assets/imgs/home_work_prod.jpg" alt="">
                    </div>
                </div>
                <div class="md:grid grid-cols-2 gap-x-2 md:max-w-screen-xl mx-auto md:my-48 my-36 md:pl-52" >
                    <div class="px-4 -mt-8">
                        <div class="text-9xl font-thin md:-ml-24 text-black">03_</div>
                        <div class="font-semibold text-3xl  pt-4 text-black">produto final</div>
                        <div class=" pt-4">A edmtech desenvolve não só protótipos, como produtos finais, através das suas linhas de produção próprias. Esta fase requer um acompanhamento constante, de forma a garantir prazos e controlo da qualidade.</div>
                        <div class="pt-4">Entre em contacto com o nosso  <a href="mailto:info@edmtech.pt" class="text-edm-blue3 font-bold">departamento comercial</a></div>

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
                        casos de estudo
                    </div>
                    <p class="pt-4">Os projectos edmtech respondem a desafios tecnológicos únicos. Nesta secção, descubra como as nossas competências ajudaram os nossos clientes a atingir os seus objectivos.</p>
                    <a href="casos_estudo.php">
                        <button  class="bg-edm-red text-white px-4 py-2 mt-4 flex" >ver mais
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
                            
                            <div class="font-light text-3xl text-white">Sistema de Aquisição de Temperatura</div>
                            <div class="text-white xl:w-2/3  mt-2">Este sistema permite a monitorização em tempo real da temperatura de até 24 sondas. Entre as suas múltiplas utilizações, foi utilizado na gestão da temperatura das pás de eólicas.</div>
                            <a href="casos_estudo.php#p3">
                                <button  class="bg-black text-white px-4 py-2 mt-4 flex" >explorar projecto
                                    <svg xmlns="http://www.w3.org/2000/svg" class="pl-2 h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                                    </svg>
                                </button>
                            </a>
                        </div>
        
                        <div class="swiper-slide pl-24 pr-24 md:pr-36 pb-24 md:pt-96 pt-48 bg-cover" style="background: linear-gradient(#00000080, #00000080), url(assets/imgs/home_CS-bike.webp) no-repeat; height: 80vh; background-size: cover">
                            <div class="font-light text-3xl text-white ">Bikesharing EDMTECH</div>
                            <div class="text-white xl:w-2/3 mt-2">A criação com sucesso de um sistema de bikesharing numa capital europeia como Lisboa em 2017 pela edmtech, criou a procura, por parte de outros municípios, de sistemas de bikesharing e de mobilidade urbana.</div>
                            <a href="casos_estudo.php#p1">
                                <button class="bg-black text-white px-4 py-2 mt-4 flex" >explorar projecto
                                    <svg xmlns="http://www.w3.org/2000/svg" class="pl-2 h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                                    </svg>
                                </button>
                            </a>
                        </div>
                        <div class="swiper-slide pl-24 pr-24 md:pr-36 pb-24 md:pt-96 pt-48 bg-cover" style="background: linear-gradient(#00000080, #00000080), url(assets/imgs/home_CS-sea.webp) no-repeat; height: 80vh; background-size: cover">
                            <div class="font-light text-3xl text-white">Bateria de Emergência para High Sea Farm Fishing</div>
                            <div class="text-white xl:w-2/3  mt-2">A produção em cativeiro de determinadas espécies de peixes em habitat selvagem controlado é dependente de autonomia energética fiável e robusta em alto mar.</div>
                            <a href="casos_estudo.php#p5" >
                                <button  class="bg-black text-white px-4 py-2 mt-4 flex" >explorar projecto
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
            
<!--END-CONTACTOS-->
            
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

