<?php
    include('submit-batteries.php')
?>

<!DOCTYPE html>
<html lang="pt">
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
    
    <style>
        [x-cloak] { display: none !important; }
    </style>


    <title>edmtech | Baterias Residenciais</title>
    <link rel="icon" type="image/x-icon" href="assets/imgs/favicon-07-1-32x32.png">
    
</head>
<body   x-data="{navbarOpen: false, scrolledFromTop: false, isModalOpen: false}"  
        @scroll.window="window.pageYOffset > 60 ? scrolledFromTop = true : scrolledFromTop = false" 
        class="font-sora font-normal text-sm w-full text-edm-gray1"
        x-on:keydown.escape="isModalOpen=false"> <!--comentado @scroll.window="window.pageYOffset > 60 ? scrolledFromTop = true : scrolledFromTop = false"-->
    <div class="relative z-1 min-h-screen bg-white">   
<!--MENU-->
        <div class="fixed w-screen bg-black bg-opacity-0 z-50 transition duration-100" :class="{'bg-opacity-50': scrolledFromTop}" >
            <?php
                    include("menu.html")
                ?>
        </div>
<!--END - MENU-->
        <main class="relative z-10 bg-white ">
<!--HEADER-->
            <header class="bg-edm-blue3 bg-[url('assets/imgs/batteries-header-13.png')] object-left-top object-contain bg-no-repeat h-[36rem] p-36" >
                <div class=" grid md:grid-cols-2 max-w-screen-xl mx-auto content-end h-full " >
                    <div></div>
                    <div class="pl-12">
                        <h1 class=" text-white  text-6xl font-bold">Unidades Residenciais</br></h1>
                    </div>
                </div>        
            </header>
            
<!--END - HEADER-->


<!---Unit Specs-->
            <section class="relative z-10 mt-24 px-12 pb-24">
                <div class="lg:grid grid-cols-2 max-w-screen-xl gap-12 mx-auto lg:items-start " >
                    <svg version="1.1" id="Layer_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px"
                            viewBox="0 0 512.7 495.5" style="enable-background:new 0 0 512.7 495.5;" xml:space="preserve" class="">
                        <style type="text/css">
                            .st0{fill:none;stroke:#000000;stroke-width:1;stroke-linecap:round;stroke-linejoin:round;stroke-miterlimit:10.0003;}
                            .st1{fill:none;stroke:#000000;stroke-linecap:round;stroke-linejoin:round;stroke-miterlimit:10;}
                            .st2{fill:none;}
                        </style>
                        <g>
                            <g>
                                <path class="st0" d="M307.4,344.2c-0.9,0.6-2,0.8-2.9,0.5c-1.4-0.4-2.3-1.8-2.5-3.6"/>
                                <line class="st1" x1="303.9" y1="344.5" x2="296.6" y2="340.2"/>
                                <path class="st1" d="M294.7,336.9c0.2,1.5,0.8,2.7,1.9,3.3"/>
                            </g>
                        </g>
                        <g>
                            <polyline class="st1" points="213.1,300.2 233.1,311.8 141.6,364.6 	"/>
                            <line class="st1" x1="45.9" y1="309.3" x2="65.9" y2="297.8"/>
                            <polygon class="st1" points="150.7,419.2 37.2,353.7 37.2,304.3 150.7,369.8 	"/>
                            <line class="st1" x1="233.1" y1="361.1" x2="150.7" y2="408.7"/>
                            <line class="st1" x1="233.1" y1="311.8" x2="233.1" y2="361.1"/>
                            <g>
                                
                                    <ellipse transform="matrix(0.9535 -0.3015 0.3015 0.9535 -107.8431 53.2703)" class="st0" cx="118.7" cy="376" rx="8.8" ry="12.9"/>
                                <ellipse transform="matrix(0.9535 -0.3015 0.3015 0.9535 -107.8431 53.2703)" class="st0" cx="118.7" cy="376" rx="6" ry="8.7"/>
                                
                                    <ellipse transform="matrix(0.9535 -0.3015 0.3015 0.9535 -107.8431 53.2703)" class="st0" cx="118.7" cy="376" rx="3.1" ry="4.5"/>
                            </g>
                        </g>
                        <g>
                            <polyline class="st1" points="213.1,227.7 233.1,239.3 141.6,292.1 	"/>
                            <line class="st1" x1="45.9" y1="236.8" x2="65.9" y2="225.3"/>
                            <polygon class="st1" points="150.7,346.7 37.2,281.2 37.2,231.8 150.7,297.3 	"/>
                            <line class="st1" x1="233.1" y1="288.6" x2="150.7" y2="336.2"/>
                            <line class="st1" x1="233.1" y1="239.3" x2="233.1" y2="288.6"/>
                            <g>
                                
                                    <ellipse transform="matrix(0.9535 -0.3015 0.3015 0.9535 -85.9851 49.8947)" class="st0" cx="118.7" cy="303.5" rx="8.8" ry="12.9"/>
                                <ellipse transform="matrix(0.9535 -0.3015 0.3015 0.9535 -85.9851 49.8947)" class="st0" cx="118.7" cy="303.5" rx="6" ry="8.7"/>
                                
                                    <ellipse transform="matrix(0.9535 -0.3015 0.3015 0.9535 -85.9851 49.8947)" class="st0" cx="118.7" cy="303.5" rx="3.1" ry="4.5"/>
                            </g>
                        </g>
                        <g>
                            <polyline class="st1" points="199.5,147.4 233.1,166.8 141.6,219.6 	"/>
                            <line class="st1" x1="45.9" y1="164.4" x2="88.4" y2="139.8"/>
                            <polygon class="st1" points="150.7,274.2 37.2,208.7 37.2,159.3 150.7,224.9 	"/>
                            <line class="st1" x1="233.1" y1="216.1" x2="150.7" y2="263.8"/>
                            <line class="st1" x1="233.1" y1="166.8" x2="233.1" y2="216.1"/>
                            <g>
                                <ellipse transform="matrix(0.9535 -0.3015 0.3015 0.9535 -64.127 46.5192)" class="st0" cx="118.6" cy="231" rx="8.8" ry="12.9"/>
                                <ellipse transform="matrix(0.9535 -0.3015 0.3015 0.9535 -64.127 46.5192)" class="st0" cx="118.6" cy="231" rx="6" ry="8.7"/>
                                <ellipse transform="matrix(0.9535 -0.3015 0.3015 0.9535 -64.127 46.5192)" class="st0" cx="118.6" cy="231" rx="3.1" ry="4.5"/>
                            </g>
                        </g>
                        <g>
                            <g>
                                <polygon class="st2" points="128.5,32.6 37,85.5 37,110.1 150.5,175.7 241.9,122.8 241.9,98.2 		"/>
                            </g>
                            <polyline class="st1" points="37,85.5 128.5,32.6 241.9,98.2 150.5,151 	"/>
                            <polygon class="st1" points="150.5,175.7 37,110.1 37,85.5 150.5,151 	"/>
                            <line class="st1" x1="241.9" y1="98.2" x2="241.9" y2="122.8"/>
                            <line class="st1" x1="241.9" y1="122.8" x2="150.5" y2="175.7"/>
                        </g>
                        <g>
                            <polyline class="st1" points="215.1,371.6 241.9,387.1 150.5,439.9 	"/>
                            <line class="st1" x1="37" y1="374.4" x2="55.1" y2="364"/>
                            <polygon class="st1" points="150.5,464.6 37,399 37,374.4 150.5,439.9 	"/>
                            <line class="st1" x1="241.9" y1="387.1" x2="241.9" y2="411.7"/>
                            <line class="st1" x1="241.9" y1="411.7" x2="150.5" y2="464.6"/>
                        </g>
                        <line class="st1" x1="397.9" y1="339.4" x2="282.6" y2="272.8"/>
                        <line class="st1" x1="397.9" y1="285.2" x2="282.6" y2="218.6"/>
                        <line class="st1" x1="397.9" y1="228.1" x2="282.6" y2="161.5"/>
                        <line class="st1" x1="397.9" y1="345.3" x2="282.6" y2="278.8"/>
                        <line class="st1" x1="397.9" y1="291.2" x2="282.6" y2="224.6"/>
                        <line class="st1" x1="397.9" y1="234.1" x2="282.6" y2="167.5"/>
                        <path class="st1" d="M397.9,396.5V210.6c0-11.6-6.2-23.1-14.5-27.9l-86.5-50c-0.8-0.4-1.6-0.8-2.4-1c-6.6-1.9-12,3.6-12,12.3v185.9
                            L397.9,396.5"/>
                        <g>
                            <g>
                                <path class="st0" d="M408,390.7c1.9,0.9,2.7,3.8,1.8,6.7c-1,3.1-3.5,5.1-5.7,4.4s-3.1-3.8-2.1-6.9c0.1-0.3,0.2-0.7,0.4-1"/>
                                <line class="st1" x1="403.5" y1="401.6" x2="396.1" y2="397.3"/>
                                <path class="st1" d="M394.4,394.5c0.2,1.3,0.9,2.3,1.8,2.8"/>
                            </g>
                        </g>
                        <g>
                            <g>
                                <path class="st0" d="M486.7,345.2c1.9,0.9,2.7,3.8,1.8,6.7c-1,3.1-3.5,5.1-5.7,4.4s-3.1-3.8-2.1-6.9c0.1-0.4,0.2-0.7,0.4-1"/>
                                <line class="st1" x1="482.3" y1="356.2" x2="475" y2="352"/>
                            </g>
                        </g>
                        <path class="st1" d="M288.1,132.3l93.2-53.8c1.8-0.9,3.9-1.2,6.2-0.5c0.8,0.2,1.6,0.6,2.4,1l86.5,50c8.3,4.8,14.5,16.3,14.5,27.9
                            v185.9l-93,53.7"/>
                        <line class="st1" x1="490.9" y1="174.4" x2="397.9" y2="228.1"/>
                        <line class="st1" x1="490.9" y1="180.4" x2="397.9" y2="234.1"/>
                    </svg>
                    <div>
                        <div class="text-7xl font-thin  text-black  my-12 tracking-tight">especificações de unidade_</div>
                        <div class=" md:pl-24  text-xl">
                            <p class=""><span class="text-3xl">•</span> &nbsp Corrente máxima de saída até 250A;</p>
                            <p class=""><span class="text-3xl">•</span> &nbsp ensão nominal de 51,2V;</p>
                            <p class=""><span class="text-3xl">•</span> &nbsp Tecnologia LFP;</p>
                            <p class=""><span class="text-3xl">•</span> &nbsp Temperatura de operação de -10 a 50°C;</p>
                            <p class=""><span class="text-3xl">•</span> &nbsp Vida útil de até 6000+ ciclos;</p>
                            <p class=""><span class="text-3xl">•</span> &nbsp  Células prismáticas.</p>
                            <img class="z-20 pt-8" src="assets/imgs/ess_unit.png" alt="" x-intersect="$el.classList.add('fadeInRtL-class')">
                            <img class="z-20 pt-8 -mt-12" src="assets/imgs/ess_unit.png" alt="" x-intersect="$el.classList.add('fadeInRtL-class')"><!---mt-24 -->
                        </div>
                    </div>
                </div>
            </section>

<!---Unit Specs cont-->   

            <section class="relative -mt-36 px-12 sm:px-0 bg-edm-blue3 pt-36 pb-24 ">
                <div class="md:max-w-screen-lg mx-auto lg:items-center justify-items-stretch" >
                    <div class="md:grid grid-cols-2">
                        <p class=" md:pl-8 text-2xl text-white">
                            Até 5 módulos empilháveis, </br> <span class="underline-6 font-semibold">de 4 a 20kWh</span>
                        </p>
                    </div>
                    <img src="" alt="" class="">
                    <div class="grid md:grid-cols-5 justify-center text-center items-end md:-mt-12 font-semibold text-white text-2xl">
                        <div>
                            <img src="assets/imgs/caixas_ESS-02.png" alt="">
                            <p class="">4kWh</p>
                        </div>
                        <div>
                            <img src="assets/imgs/caixas_ESS-03.png" alt="">
                            <p class="">8kWh</p>
                        </div>
                        <div>
                            <img src="assets/imgs/caixas_ESS-04.png" alt="">
                            <p class="">12kWh</p>
                        </div>
                        <div>
                             <img src="assets/imgs/caixas_ESS-05.png" alt="">
                            <p class="">16kWh</p>
                        </div>
                        <div>
                            <img src="assets/imgs/caixas_ESS-06.png" alt="">
                            <p class="">20kWh</p>
                        </div>
                    </div>
                </div>
            </section>


            <section class="relative z-10 py-32 px-12 bg-white">
            <!--<div class=" text-2xl font-medium  text-black  max-w-screen-lg  mx-auto mt-4 mb-24 tracking-tight">Inverter Compatibility</div>-->
                    <div class=" lg:grid grid-cols-4 max-w-screen-lg gap-8 mx-auto justify-center" >
                        <div>   
                            <h1 class="text-lg  font-semibold  text-black mb-4">Off-Grid e Backup</h1>
                            <p>A EDMTECH oferece aplicações fora da rede (Off-grid) e capacidade de energia de emergência com alta capacidade de descarga. O ESS pode fornecer energia para uma casa remota ou ser usado como reserva para cargas sensíveis.</p>
                        </div>
                        <div>   
                            <h1 class="text-lg  font-semibold  text-black mb-4">Otimização do Autoconsumo</h1>
                            <p>O autoconsumo de energia renovável é o futuro. À medida que os subsídios à geração renovável diminuem ao redor do mundo e os preços da eletricidade aumentam, torna-se mais econômico consumir a energia que você mesmo gera.</p>
                        </div>
                        <div>   
                            <h1 class="text-lg  font-semibold  text-black mb-4">Baterias LFP da EDMTECH</h1>
                            <p>A química robusta e o design universal podem funcionar em uma ampla gama de temperaturas e áreas ao redor do mundo. Sendo livre de cobalto, a EDMTECH ESS de Fosfato de Ferro Lítio garante segurança, vida útil prolongada e potência.</p>
                        </div>
                        <div>   
                            <h1 class="text-lg  font-semibold  text-black mb-4">Aplicação Versátil </h1>
                            <p>Desde aplicações domésticas até comerciais, você pode usar o Edmtech LV para construir seu sistema. Como instalador, você deseja trabalhar de uma maneira mais fácil, empilhando unidades e adaptando-as às necessidades de seus clientes. Comece pequeno e adicione mais unidades para escalar a capacidade a qualquer momento.</p>
                        </div>
                    </div>  
                </div>
            </section>


<!---Inverters-->
            <section class="relative pb-24 z-10 bg-white ">
                <div class=" text-2xl font-medium  text-black  max-w-screen-lg  mx-auto mb-12 tracking-tight">Compatibilidades com Inversores</div>
                    <div class=" lg:grid grid-cols-3 max-w-screen-lg gap-4 mx-auto  mt-8 justify-items-center items-center" >
                        <img class="" src="assets/imgs/logos_inverter/logo1.jpg" alt="" >
                        <img class="" src="assets/imgs/logos_inverter/logo2.jpg" alt="" >
                        <img class="" src="assets/imgs/logos_inverter/logo3.jpg" alt="" >
                    </div>
                    <div class=" lg:grid grid-cols-3 max-w-screen-lg gap-4 mx-auto  mt-8 justify-items-center items-center" >
                        <img class="" src="assets/imgs/logos_inverter/logo4.jpg" alt="" >
                        <img class="" src="assets/imgs/logos_inverter/logo5.jpg" alt="" >
                        <img class="" src="assets/imgs/logos_inverter/logo6.jpg" alt="" >
                    </div>
                    
                </div>
            </section>

            <section class="relative z-10 md:grid grid-cols-2 h-auto">
                <a href="baterias-ev-lev.php">
                    <div class="relative w-full bg-center bg-cover  bg-no-repeat bg-[url('assets/imgs/ES_1.jpg')] overflow-hidden" style="padding-bottom: 50%;">
                        <div class="absolute inset-0 flex flex-col items-center justify-center text-2xl font-semibold text-white md:hover:bg-edm-blue4/70 md:bg-transparent bg-edm-blue4/70">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16  text-white rotate-45 mb-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M8 7l4-4m0 0l4 4m-4-4v18" />
                            </svg>    
                            <p>Veículos Elétricos</p>
                            <p>Mobilidade Ligeira</p>
                        </div>
                    </div>
                </a>
                <a href="baterias-industrial.php">
                    <div class="relative w-full bg-center bg-cover  bg-no-repeat bg-[url('assets/imgs/ES_3.jpg')] overflow-hidden" style="padding-bottom: 50%;">
                        <div class="absolute inset-0 flex flex-col items-center justify-center text-2xl font-semibold text-white md:hover:bg-edm-orange/70 md:bg-transparent bg-edm-orange/70">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16  text-white rotate-45 mb-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M8 7l4-4m0 0l4 4m-4-4v18" />
                            </svg>  
                            <p>Sistemas de Armazenamento de Energia</p>
                            <p>Aplicações Industriais</p>
                        </div>
                    </div>
                </a>
            </section>


                   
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


            <div class="relative z-10 grid grid-cols-5">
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
                            <a href="areas.php"><svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8  text-white " fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7l4-4m0 0l4 4m-4-4v18" />
                            </svg></a>
                        </div>
                        <h3 class="font-bold text-2xl text-center mt-8 text-black">
                            Áreas de Atuação
                        </h3>
                        <p class="text-center mt-4">A EDMTECH atua em diferentes frentes, aproveitando ao máximo o seu know-how, parcerias e sinergias criadas ao longo dos anos.</p>
                    </div>
                    <div class="mx-auto mt-16">
                        <div class="bg-edm-blue3  h-24 w-24 flex rounded-full rotate-45 justify-center items-center text-center mx-auto width-min" x-intersect="$el.classList.add('fadeGrowRot-class')">
                            <a href="baterias.php"><svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8  text-white " fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7l4-4m0 0l4 4m-4-4v18" />
                            </svg></a>
                        </div>
                        <h3 class="font-bold text-2xl text-center mt-8 text-black">
                            Baterias
                        </h3>
                        <p class="text-center mt-4">A experiência da EDMTECH no desenvolvimento de baterias costumizadas permite-nos encontrar a solução ideal para si.</p>
                    </div>
                    <div class="mx-auto mt-16">
                        <div class="bg-edm-blue3  h-24 w-24 flex rounded-full rotate-45 justify-center items-center text-center mx-auto width-min" x-intersect="$el.classList.add('fadeGrowRot-class')">
                            <a href="casos_estudo.php"><svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8  text-white " fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7l4-4m0 0l4 4m-4-4v18" />
                            </svg></a>
                        </div>
                        <h3 class="font-bold text-2xl text-center mt-8 text-black">
                            Casos de Estudo
                        </h3>
                        <p class="text-center mt-4">Conheça alguns projectos da EDMTECH, e como abordaram os desafios dos seus clientes com sucesso.</p>
                    </div>                      
                </div>
            </section>
<!--END OUTROS-->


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

