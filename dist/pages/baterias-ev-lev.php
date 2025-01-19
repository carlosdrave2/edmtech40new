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
            <header class="object-left-top object-contain bg-no-repeat bg-[url('assets/imgs/batteries-header-12.png')] h-[48rem]" >
                <div class=" grid md:grid-cols-2 max-w-screen-xl mx-auto content-end h-full" >
                    <div></div>
                    <div class="pl-12">
                        <h1 class=" text-black  text-6xl font-bold">Veículos Elétricos <span class="text-edm-blue4">&</span></br>Mobilidade Ligeira</h1>
                        <ul class="mt-8">
                            <li class="my-4">
                                <a href="">
                                    <div class=" flex flex-row items-center">
                                       <svg version="1.1" id="Layer_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px"
                                        viewBox="0 0 40 40" style="enable-background:new 0 0 40 40;" xml:space="preserve" class="h-6 w-6 stroke-edm-blue3  stroke-2	mr-2">
                                        <style type="text/css">
                                            .st0{fill:none;stroke-miterlimit:10; }
                                        </style>
                                        <polyline class="st0 " points="36.9,2.9 36.9,36.9 2.9,36.9 "/>
                                        <line class="st0 " x1="2.9" y1="2.9" x2="36.9" y2="36.9"/>
                                        </svg>
                                        <p class="text-2xl">Seleção de Células</p>      
                                    </div>                                                              
                                </a>
                            </li>
                            <li class="my-4">
                                <a href="">
                                    <div class=" flex flex-row items-center">
                                       <svg version="1.1" id="Layer_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px"
                                        viewBox="0 0 40 40" style="enable-background:new 0 0 40 40;" xml:space="preserve" class="h-6 w-6 stroke-edm-blue3  stroke-2	mr-2">
                                        <style type="text/css">
                                            .st0{fill:none;stroke-miterlimit:10; }
                                        </style>
                                        <polyline class="st0 " points="36.9,2.9 36.9,36.9 2.9,36.9 "/>
                                        <line class="st0 " x1="2.9" y1="2.9" x2="36.9" y2="36.9"/>
                                        </svg>
                                        <p class="text-2xl">BMS</p>      
                                    </div>                                                              
                                </a>
                            </li>
                            <li class="my-4">
                                <a href="">
                                    <div class=" flex flex-row items-center">
                                       <svg version="1.1" id="Layer_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px"
                                        viewBox="0 0 40 40" style="enable-background:new 0 0 40 40;" xml:space="preserve" class="h-6 w-6 stroke-edm-blue3  stroke-2	mr-2">
                                        <style type="text/css">
                                            .st0{fill:none;stroke-miterlimit:10; }
                                        </style>
                                        <polyline class="st0 " points="36.9,2.9 36.9,36.9 2.9,36.9 "/>
                                        <line class="st0 " x1="2.9" y1="2.9" x2="36.9" y2="36.9"/>
                                        </svg>
                                        <p class="text-2xl">Casing</p>      
                                    </div>                                                              
                                </a>
                            </li>
                            <li class="my-4">
                                <a href="">
                                    <div class=" flex flex-row items-center">
                                       <svg version="1.1" id="Layer_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px"
                                        viewBox="0 0 40 40" style="enable-background:new 0 0 40 40;" xml:space="preserve" class="h-6 w-6 stroke-edm-blue3  stroke-2	mr-2">
                                        <style type="text/css">
                                            .st0{fill:none;stroke-miterlimit:10; }
                                        </style>
                                        <polyline class="st0 " points="36.9,2.9 36.9,36.9 2.9,36.9 "/>
                                        <line class="st0 " x1="2.9" y1="2.9" x2="36.9" y2="36.9"/>
                                        </svg>
                                        <p class="text-2xl">Produção OEM de Baterias</p>      
                                    </div>                                                              
                                </a>
                            </li>
                            <li class="my-4">
                                <a href="">
                                    <div class=" flex flex-row items-center">
                                       <svg version="1.1" id="Layer_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px"
                                        viewBox="0 0 40 40" style="enable-background:new 0 0 40 40;" xml:space="preserve" class="h-6 w-6 stroke-edm-blue3  stroke-2	mr-2">
                                        <style type="text/css">
                                            .st0{fill:none;stroke-miterlimit:10; }
                                        </style>
                                        <polyline class="st0 " points="36.9,2.9 36.9,36.9 2.9,36.9 "/>
                                        <line class="st0 " x1="2.9" y1="2.9" x2="36.9" y2="36.9"/>
                                        </svg>
                                        <p class="text-2xl">Projeto de Cablagem</p>      
                                    </div>                                                              
                                </a>
                            </li>
                            <li class="my-4">
                                <a href="">
                                    <div class=" flex flex-row items-center">
                                       <svg version="1.1" id="Layer_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px"
                                        viewBox="0 0 40 40" style="enable-background:new 0 0 40 40;" xml:space="preserve" class="h-6 w-6 stroke-edm-blue3  stroke-2	mr-2">
                                        <style type="text/css">
                                            .st0{fill:none;stroke-miterlimit:10; }
                                        </style>
                                        <polyline class="st0 " points="36.9,2.9 36.9,36.9 2.9,36.9 "/>
                                        <line class="st0 " x1="2.9" y1="2.9" x2="36.9" y2="36.9"/>
                                        </svg>
                                        <p class="text-2xl">Desenvolvimento<span class="text-gray-400 "> & </span>Produção</p>      
                                    </div>                                                              
                                </a>
                            </li>
                        </ul>                                                                                                
                    </div>
                </div>        
            </header>
            
<!--END - HEADER-->


<!---Cell Selection-->
            <section class="mt-16 px-12">
                <div class="relative lg:grid grid-cols-2 max-w-screen-xl gap-12 mx-auto lg:items-center " >
                    <div class=" md:pl-24  py-8 sm:py-0 text-base">
                        <div class="text-7xl font-thin md:-ml-16 text-black -mt-12 my-4 tracking-tight">seleção de células_</div>
                        <p>Uma <span class="underline-6 font-semibold">célula prismática</span> é uma célula cuja química está contida num invólucro rígida. A sua forma retangular permite empilhar eficientemente várias unidades num módulo de bateria. Existem dois tipos de células prismáticas: as folhas de eletrodo dentro do ivólucro (ânodo, separador, cátodo) são ou empilhadas ou enroladas e achatadas.</p>
                        <p>Células prismáticas empilhadas podem libertar mais energia de uma vez, oferecendo melhor desempenho, enquanto células prismáticas achatadas contêm mais energia, oferecendo mais durabilidade.</p>
                    </div>
                    <img class="z-20 sm:scale-75 lg:-translate-x-6" src="assets/imgs/battery-1.jpg" alt="" x-intersect="$el.classList.add('fadeInRtL-class')"><!---mt-24 -->
                </div>
                <div class="relative lg:grid grid-cols-2 max-w-screen-xl  gap-12 mx-auto xl:-mt-36  lg:items-center" >
                    <div class=" md:pl-24 py-8 sm:py-0 text-base">
                        <p><span class="underline-6 font-semibold">Células cilíndricas</span> têm mais potência do que células prismáticas, mas podem armazenar menos energia. Embora as células cilíndricas possam vir a ser superadas por células prismáticas, ainda são muito populares em muitas aplicações e veículos elétricos de alto desempenho.</p>
                    </div>
                    <img class="z-10 sm:scale-75 lg:translate-x-6"  src="assets/imgs/bat_02.jpg" alt="" x-intersect="$el.classList.add('fadeInRtL-class')" > <!--scale-75 - -mt-24-->
                </div>             
            </section>

<!---BMS-->   

            <section class=" -mt-20 px-12 sm:px-0 bg-edm-blue3 pt-36 pb-12 ">
                <div class="relative md:grid grid-cols-2 md:max-w-screen-xl mx-auto lg:items-center justify-items-stretch" >
                    <div class=" md:pl-24  py-8 sm:py-0 text-base text-white">
                        <div class="text-7xl font-thin md:-ml-16 -mt-12 my-4 tracking-tight">bms_</div>
                        <p class="text-2xl mb-2 text-gray-200">Battery Management System</p>
                        <p class="text-gray-200">O BMS é o sistema electrónico que gere uma bateria recarregável. É responsável por comunicar dados sobre carregamentos, monitorizar os valores da voltagem, temperatura, corrente, saúde da bateria, ciclos de vida, etc. O BMS é parte integral de uma bateria e a edmtech desenvolve e produz todo o sistema, da bateria ao BMS. 
                        </p>
                        <img x-intersect="$el.classList.add('fadeInLtR-class')" class="z-10  md:-ml-24"  src="assets/imgs/batteries_bms_2.png" alt="">
                    </div>
                    <img class="p-8 justify-self-center self-start" src="assets/imgs/batteries_bms_white.png" alt="">
                </div>                             
            </section>

<!---Casing-->
         <section class="md:-mt-24 p-12 bg-[url('assets/imgs/batteries_3.png')] bg-no-repeat bg-left-top">
            <div class="relative lg:grid grid-cols-2 max-w-screen-xl mx-auto lg:items-center " >
                <div class=" lg:pl-24  p-8  pt-16 text-base  self-end bg-white">
                    <div class="text-7xl font-thin lg:-ml-16 text-black -mt-12 my-4 tracking-tight">casing_</div>
                    <p><span class="underline-6 font-semibold">Casing determines how all of the parts interface mechanically</span> </p>
                    <p>Optimal energy flow, easy interior access, resistance to temperature changes, dirt and humidity, battery health, user safety, components layout are key characteristics to keep track of.</p>
                    </br>
                    <p class="font-bold">We develop custom casings taking into account the specifications of each project. </p>
                </div>
                <img class="z-20 sm:scale-75 lg:-translate-x-6" src="assets/imgs/batteries_ebikes.jpg" alt=""><!---mt-24 -->
            </div>                             
        </section>   


<!---Cables-->        
        <section class="bg-edm-blue3">
            <div class="max-w-screen-xl mx-auto ">
                <div class="grid h-full md:grid-cols-2">
                    <div class="text-gray-200 p-24">
                        <h2 class="text-7xl font-thin lg:-ml-16 text-white my-4 tracking-tight">projetos de cablagem_</h2>
                        
                        <p class="py-8 text-base">
                        Trabalhamos com os principais fabricantes de cabos do mundo.
                        Temos acesso a novos modelos de cabos antes de serem lançados no mercado.
                            <ul class="pl-6 text-base">
                                <li class="list-disc list-outside">Seleção dos conectores mais adequados, verificação e design de todas as conexões e dimensões dos cabos. </li>
                                <li class="list-disc list-outside">Produção de protótipos, séries pequenas e produção em massa.</li>
                                <li class="list-disc list-outside">Desenvolvimento costumizado de conectores para clientes que valorizam detalhes diferenciadores.</li>
                            </ul>
                        </p>
                    </div>
                    <div class="" x-intersect="$el.classList.add('fadeInRtL-class')">
                        <img class="h-full object-cover" src="assets/imgs/batteries-cables.webp" alt="">
                    </div>
                </div>
            </div>
        </section>


                   
<!---IoT and Prod--> 
        <section class="">
            <div class="max-w-screen-xl mx-auto py-24 px-24">
                <h2 class="text-7xl font-thin lg:-ml-16 text-black my-4 tracking-tight">desenvolvimento <span class="text-edm-blue3">&</span> produção_</h2>
                <div class="md:grid grid-cols-3 gap-12 align-top">
                    <div class="py-8 grid grid-cols-1 content-start">
                        <div class=" my-4">
                            <svg id="Layer_3" data-name="Layer 3" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 96 98.82" class="h-24 w-24 ">
                                <defs>
                                    <style>
                                    .cls-1 {stroke: #00aad3;}
                                    .cls-1, .cls-2 {stroke-miterlimit: 10;}
                                    .cls-1, .cls-2, .cls-3, .cls-4 {stroke-linecap: round; stroke-width: 1.4px;}
                                    .cls-1, .cls-3, .cls-4 {fill: none;}
                                    .cls-2 {fill: #fff;}
                                    .cls-2, .cls-4 { stroke: #e74f3d;}
                                    .cls-3 {stroke: #a5a5a5;}
                                    .cls-3, .cls-4 {stroke-linejoin: round;}
                                    </style>
                                </defs>
                                <polyline class="cls-1" points="48.24 6.18 11.77 27.24 11.77 69.35 48.24 90.4"/>
                                <polyline class="cls-4" points="48.24 90.4 84.71 69.35 84.71 27.24 48.24 6.18"/>
                                <g>
                                    <line class="cls-3" x1="48.24" y1="22.83" x2="48.24" y2="73.76"/>
                                    <line class="cls-3" x1="70.29" y1="35.56" x2="26.18" y2="35.56"/>
                                    <line class="cls-3" x1="70.29" y1="61.03" x2="26.18" y2="61.03"/>
                                    <line class="cls-3" x1="70.29" y1="48.3" x2="26.18" y2="48.3"/>
                                    <line class="cls-3" x1="70.29" y1="35.56" x2="26.18" y2="61.03"/>
                                    <polygon class="cls-3" points="26.18 35.56 26.18 61.03 48.24 73.76 70.29 61.03 70.29 35.56 48.24 22.83 26.18 35.56"/>
                                </g>
                                <path class="cls-2" d="M62.01,32.89v26.33l-13.78,7.95-13.78-7.95v-26.33h27.55Z"/>
                                <polygon class="cls-1" points="38.34 45.72 38.34 50.91 40.48 52.15 42.62 50.91 42.62 45.72 38.34 45.72"/>
                                <polygon class="cls-1" points="46.1 45.72 46.1 50.91 48.24 52.15 50.37 50.91 50.37 45.72 46.1 45.72"/>
                                <polygon class="cls-1" points="46.1 36.53 46.1 41.72 48.24 42.95 50.37 41.72 50.37 36.53 46.1 36.53"/>
                                <polygon class="cls-1" points="46.1 54.92 46.1 60.11 48.24 61.34 50.37 60.11 50.37 54.92 46.1 54.92"/>
                                <polygon class="cls-1" points="53.86 45.72 53.86 50.91 55.99 52.15 58.13 50.91 58.13 45.72 53.86 45.72"/>
                            </svg>
                        </div>
                        <h5 class="text-2xl font-semibold py-4">Base em Portugal</h5>
                        <ul class="pl-4">
                            <li class="list-disc list-outside">Monitorização Próxima do Projeto</li>
                            <li class="list-disc list-outside">Serviço Pós-Venda Sem Falhas</li>
                            <li class="list-disc list-outside">Indústrias Locais</li>
                            <li class="list-disc list-outside">Garantia de Rastreabilidade Completa</li>
                            <li class="list-disc list-outside">Redução de tempo de espera e custos de transporte</li>
                            <li class="list-disc list-outside">Opção para design e produção de BMS em Portugal</li>
                        </ul>
                    </div>
                    <div class="py-8 grid grid-cols-1 content-start">
                        <div class=" my-4">
                            <svg id="Layer_2" data-name="Layer 2" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 96 98.82" class="stroke-edm-red h-24 w-24 ">
                                <defs>
                                    <style>
                                    .cls-5 {fill: none; stroke-linecap: round; stroke-linejoin: round; stroke-width: 1.4px; }
                                    </style>
                                </defs>
                                <path class="cls-5" d="M70.11,60.7l-21.61,12.42-21.6-12.42L48.58,23.43l21.53,37.27Zm15.83,9.12l-15.83-9.12M48.5,5.25V73.12m-21.6-12.42l-15.83,9.12m74.87,0V26.77L48.5,5.25,11.07,26.77v43.04l37.44,21.52,37.44-21.52Z"/>
                            </svg>
                        </div>
                        <h5 class="text-2xl font-semibold py-4">Desenvolvimento IoT</h5>
                        <ul class="pl-4">
                            <li class="list-disc list-outside">Interface entre LEV e telemóvel via bluetooth (eliminando a necessidade de LCD)<span class="text-edm-blue4 font-semibold"> LEV</span></li>                  
                            <li class="list-disc list-outside">Acelerómetro para identificar possíveis roubos e notificar usuários<span class="text-edm-blue4 font-semibold"> LEV</span</li>
                            <li class="list-disc list-outside">Para ebikes, integração com o cadeado eletrónico Axa, permitindo trancar sua bicicleta em qualquer lugar<span class="text-edm-blue4 font-semibold"> LEV</span</li>
                            <li class="list-disc list-outside">GSM/LTE usado sempre ou apenas em caso de roubo conforme solicitação do cliente - Pequenas dimensões<span class="text-edm-blue4 font-semibold"> LEV</span</li>
                            <li class="list-disc list-outside">Baixo consumo<span class="text-edm-blue4 font-semibold"> LEV</span></li>
                            <li class="list-disc list-outside">Dados da viagem podem ser enviados em tempo real para o smartphone do usuário por Bluetooth <span class="text-edm-blue4 font-semibold"> LEV</span/li>
                            <li class="list-disc list-outside">Integração com o protocolo CANBUS do VE e configuração dos parâmetros do Controlador e BMS<span class="text-edm-blue4 font-semibold"> LEV & EV</span</li>
                            <li class="list-disc list-outside">Registo de Alarmes e Erros<span class="text-edm-blue4 font-semibold"> LEV & EV</span/li>
                            <li class="list-disc list-outside">Solução de múltiplos sensores (temperatura, inércia, pressão, localização, etc)<span class="text-edm-blue4 font-semibold"> LEV & EV</span/li>
                            <li class="list-disc list-outside">Registo de log da Caixa Preta <span class="text-edm-blue4 font-semibold"> EV</span/li>
                            <li class="list-disc list-outside">Comunicação sem fio para gestão em nuvem e Active Learning <span class="text-edm-blue4 font-semibold"> EV</span/li>
                        </ul>
                    </div>
                    <div class="py-8 grid grid-cols-1 content-start">
                        <div class=" my-4">
                            <svg id="Layer_1" data-name="Layer 1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 96 98.82" class="h-24 w-24 ">
                                <defs>
                                    <style>
                                    .cls-1 {fill: none;stroke: #00aad3;stroke-width: 1.4px;}
                                    </style>
                                </defs>
                                <line class="cls-1" x1="20.94" y1="64.15" x2="11.43" y2="69.58"/>
                                <line class="cls-1" x1="48.3" y1="5.72" x2="48.3" y2="16.76"/>
                                <line class="cls-1" x1="85.17" y1="69.58" x2="75.66" y2="64.15"/>
                                <polygon class="cls-1" points="85.17 69.58 85.17 27.01 48.3 5.72 11.43 27.01 11.43 69.58 48.3 90.87 85.17 69.58"/>
                                <polygon class="cls-1" points="34.62 24.66 34.62 40.45 48.3 48.35 61.98 40.45 61.98 24.66 48.3 16.76 34.62 24.66"/>
                                <polyline class="cls-1" points="34.62 40.45 20.94 48.35 20.94 64.15 34.62 72.05 48.3 64.15 48.3 48.35"/>
                                <polyline class="cls-1" points="48.3 64.15 61.98 72.05 75.66 64.15 75.66 48.35 61.98 40.45"/>
                                <polygon class="cls-1" points="40.38 27.98 40.38 37.13 48.3 41.7 56.22 37.13 56.22 27.98 48.3 23.41 40.38 27.98"/>
                                <polygon class="cls-1" points="26.7 51.68 26.7 60.82 34.62 65.39 42.54 60.82 42.54 51.68 34.62 47.11 26.7 51.68"/>
                                <polygon class="cls-1" points="54.06 51.68 54.06 60.82 61.98 65.39 69.9 60.82 69.9 51.68 61.98 47.11 54.06 51.68"/>
                            </svg>
                        </div>
                        <h5 class="text-2xl font-semibold py-4">Produção de Baterias</h5>
                        <ul class="pl-4">
                            <li class="list-disc list-outside">Sistema de gestão de pedidos com monitorização em tempo real para o cliente</li>
                            <li class="list-disc list-outside">Armazenamento de baterias em condições adequadas de armazenamento</li>
                            <li class="list-disc list-outside">Definação de perfil de usuário e adaptação da resposta do LEV a diferentes situações: off-road, estrada, subida, descida, níveis de assistência dependendo da capacidade da bateria disponível.</li>
                            <li class="list-disc list-outside">Diagnóstico Online.</li>
                            <li class="list-disc list-outside">Capacidade de programar assistência remota.</li>
                            <li class="list-disc list-outside">Personalização de acordo com os requisitos do cliente.</li>
                            <li class="list-disc list-outside">Trabalhamos diretamente com os grandes produtores de células e marcas conhecidas (Samsung, LG), mas podemos oferecer soluções de menor custo. </li>
                            <li class="list-disc list-outside">Estudos Térmicos</li>

                        </ul>                        
                    </div>
                </div>
            </div>
        </section>

        <section class="md:grid grid-cols-2 h-auto">
                <a href="baterias-residencial.php">
                    <div class="relative w-full bg-center bg-cover  bg-no-repeat bg-[url('assets/imgs/ES_2.jpg')] overflow-hidden" style="padding-bottom: 50%;">
                        <div class="absolute inset-0 flex flex-col items-center justify-center text-2xl font-semibold text-white md:hover:bg-edm-blue2/70 md:bg-transparent bg-edm-blue2/70">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16  text-white rotate-45 mb-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M8 7l4-4m0 0l4 4m-4-4v18" />
                            </svg>  
                            <p>Unidades Residenciais</p>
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

