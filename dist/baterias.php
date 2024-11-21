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
                include("menu.html")
            ?>
        </div>
<!--END - MENU-->
        <main class="relative z-10 bg-white ">
<!--HEADER-->
            <header class="z-0 relative flex  h-[40vh] justify-center overflow-hidden items-center"><!-- -mt-16 -->


                <video autoplay loop muted class="absolute z-10 w-auto min-w-full min-h-full max-w-none">
                    <source src="assets/videos/batteries_vid-blue.mp4" type="video/mp4"/>
                    Your browser does not support the video tag.
                </video>
                
            </header>
<!--END - HEADER-->


<!----->
            <section class="mb-36">
                <div class="relative md:grid grid-cols-2 max-w-screen-xl mx-auto items-center -mt-36 bg-white pt-24 pl-24 " >
                    <div class=" ">
                        <h2 class="font-semibold text-4xl  text-black l">
                            Dizemos "ciclos de vida" porque as baterias são objectos com vida.
                        </h2>
                        <p class="mt-8 text-xl font-light leading-relaxed">
                            Damos vida aos seus produtos e projetos com as nossas baterias.
                            Com mais de 10 anos de experiência a desenvolver e integrar electrónica e mecânica para projetos dos nossos clientes, o nosso foco nas baterias
                            tem crescido cada vez mais, de forma natural.
                            </br> 
                            </br> 
                            No nosso portefólio integramos agora tanto <span class=" underline-6 font-semibold "> soluções de grande volume</span> como baterias para ebikes, 
                            como <span class=" underline-6 font-semibold ">soluções customizadas para a indústria</span>.
                            
                        </p>
                    </div>
                    <div class="z-10  -md:ml-12 bg-white">
                        <video autoplay loop muted>
                            <source src="assets/videos/home_waves.mp4" type="video/mp4">
                            Your browser does not support the video tag.
                        </video>                                                    
                    </div>
                </div>             
            </section>
<!---->
            <section>
                <div class="grid md:grid-cols-5 md:max-w-screen-xl mx-auto ">
                    <img src="assets/imgs/ES_1.jpg"/>
                    <div class="p-4 flex items-center">
                        <div class="border-t border-black pl-8 -ml-8">
                            <h1 class="my-2 text-2xl font-semibold">e-Bike</h1>
                            <p>Lorem ipsum dolor sit, amet consectetur adipisicing elit. </p>
                            <button class="text-white  bg-black px-3 py-1 mt-6 mb-6 flex w-max text-sm" @click="isModalOpen = true">
                                more
                                <svg xmlns="http://www.w3.org/2000/svg" class="pl-2 h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                                </svg>
                            </button>
                        </div>
                    </div>
                    <img src="assets/imgs/ES_1.jpg"/>
                    <div class="p-4 flex items-center">
                        <div class="border-t border-black pl-8 -ml-8">
                            <h1 class="my-2 text-2xl font-semibold">e-Bike</h1>
                            <p>Lorem ipsum dolor sit, amet consectetur adipisicing elit. </p>
                            <button class="text-white  bg-black px-3 py-1 mt-6 mb-6 flex w-max text-sm" @click="isModalOpen = true">
                                more
                                <svg xmlns="http://www.w3.org/2000/svg" class="pl-2 h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                                </svg>
                            </button>
                        </div>
                    </div>
                    <div></div>
                    <div></div>
                    <img src="assets/imgs/ES_1.jpg"/>
                    <div class="p-4 flex items-center">
                        <div class="border-t border-black pl-8 -ml-8">
                            <h1 class="my-2 text-2xl font-semibold">e-Bike</h1>
                            <p>Lorem ipsum dolor sit, amet consectetur adipisicing elit. </p>
                            <button class="text-white  bg-black px-3 py-1 mt-6 mb-6 flex w-max text-sm" @click="isModalOpen = true">
                                more
                                <svg xmlns="http://www.w3.org/2000/svg" class="pl-2 h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                                </svg>
                            </button>
                        </div>
                    </div>
                    <img src="assets/imgs/ES_1.jpg"/>
                    <div class="p-4 flex items-center">
                        <div class="border-t border-black pl-8 -ml-8">
                            <h1 class="my-2 text-2xl font-semibold">e-Bike</h1>
                            <p>Lorem ipsum dolor sit, amet consectetur adipisicing elit. </p>
                            <button class="text-white  bg-black px-3 py-1 mt-6 mb-6 flex w-max text-sm" @click="isModalOpen = true">
                                more
                                <svg xmlns="http://www.w3.org/2000/svg" class="pl-2 h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                                </svg>
                            </button>
                        </div>
                    </div>
                    <img src="assets/imgs/ES_1.jpg"/>
                    <div class="p-4 flex items-center">
                        <div class="border-t border-black pl-8 -ml-8">
                            <h1 class="my-2 text-2xl font-semibold">e-Bike</h1>
                            <p>Lorem ipsum dolor sit, amet consectetur adipisicing elit. </p>
                            <button class="text-white  bg-black px-3 py-1 mt-6 mb-6 flex w-max text-sm" @click="isModalOpen = true">
                                more
                                <svg xmlns="http://www.w3.org/2000/svg" class="pl-2 h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                                </svg>
                            </button>
                        </div>
                    </div>
                    <img src="assets/imgs/ES_1.jpg"/>
                    <div class="p-4 flex items-center">
                        <div class="border-t border-black pl-8 -ml-8">
                            <h1 class="my-2 text-2xl font-semibold">e-Bike</h1>
                            <p>Lorem ipsum dolor sit, amet consectetur adipisicing elit. </p>
                            <button class="text-white  bg-black px-3 py-1 mt-6 mb-6 flex w-max text-sm" @click="isModalOpen = true">
                                more
                                <svg xmlns="http://www.w3.org/2000/svg" class="pl-2 h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                                </svg>
                            </button>
                        </div>
                    </div>
                    <div></div>
                </div>
            </section>
            

<!--7 CARACTERÍSTICAS BATERIAS-->
            <div class=" md:px-12 pt-12 ">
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
<!--END-7 CARACTERÍSTICAS BATERIAS-->

<!--3 TIPOS DE BATERIAS-->
            <section class="md:grid grid-cols-3 h-auto mt-36">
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

