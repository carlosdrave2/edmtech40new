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
            <header class="bg-edm-white bg-[url('assets/imgs/batteries-header-32.png')] object-left-top object-contain bg-no-repeat h-[36rem] p-24" >
                <div class=" grid md:grid-cols-2 max-w-screen-xl mx-auto content-end h-full " >
                    <div></div>
                    <div class="pl-12">
                        <h1 class=" text-black  text-5xl font-bold">Baterias para Equipamentos Industriais<h1>
                    </div>
                </div>        
            </header>
            
<!--END - HEADER-->
            <section class="relative z-10  bg-edm-orange">
                <div class="lg:grid grid-cols-2 max-w-screen-xl gap-12 mx-auto self-end p-12 bg-white" >                    
                    <div class=" md:pl-6  text-lg self-baseline"> 
                        <p>O <span class="font-semibold underline-6">Sistema de Armazenamento de Energia Industrial EDMTECH</span> é um sistema ESS que atende à demanda industrial com todas as necessidades de desempenho, além de ser "plug and play" e seguro.</p>
                        <img class="px-8 mt-24" src="assets/imgs/ess_unit.png" alt="">
                    </div>                                                                     
                    <div class=" md:pl-6  text-lg items-center"> 
                        <p><span class="font-semibold underline-6">O Sistema de Armazenamento de Energia Industrial EDMTECH</span> pode fornecer uma solução containerizada integrada de acordo com a demanda dos clientes. Baseado na avançada tecnologia de bateria LFP, sistema inteligente de gestão de bateria e sistema de conversão de energia confiável, pode realizar suavização da saída de energia, corte de picos, regulação de frequência, resposta ativa transitória de potência e suporte transitório de tensão, para manter o sistema de energia funcionando de forma segura, estável e confiável.</p>
                    </div>                                                         
                </div>
            </section>

<!---project blueprint_-->
            <section class="relative z-10 px-12 py-36">
                <div class="lg:grid grid-cols-2 max-w-screen-xl gap-12 mx-auto lg:items-start" >
                    <img src="assets/imgs/ESS_system.jpg" alt="">
                    <div>
                        <div class="text-7xl font-thin  text-black  my-12 tracking-tight">plano de projeto_</div>
                        <div class=" md:pl-6  text-xl grid grid-cols-8 items-center">
                            <div class="col-span-1"><p class="text-3xl text-edm-blue3 text-right">1.&nbsp</p></div>
                            <div class="col-span-7"><p class=""> &nbsp Max. Agrupamento de Baterias</p></div>
                        </div>
                        <div class=" md:pl-6  text-xl grid grid-cols-8 items-center">
                            <div class="col-span-1"><p class="text-3xl text-edm-blue3 text-right">2.&nbsp</p></div>
                            <div class="col-span-7"><p class=""> &nbsp Célula</p></div>
                        </div>
                        <div class=" md:pl-6  text-xl grid grid-cols-8 items-center">
                            <div class="col-span-1"><p class="text-3xl text-edm-blue3 text-right">3.&nbsp</p></div>
                            <div class="col-span-7"><p class=""> &nbsp Módulo</p></div>
                        </div>
                        <div class=" md:pl-6  text-xl grid grid-cols-8 items-center">
                            <div class="col-span-1"><p class="text-3xl text-edm-blue3 text-right">4.&nbsp</p></div>
                            <div class="col-span-7"><p class=""> &nbsp Inversor AC/DC</p></div>
                        </div>
                        <div class=" md:pl-6  text-xl grid grid-cols-8 items-center">
                            <div class="col-span-1"><p class="text-3xl text-edm-blue3 text-right">5.&nbsp</p></div>
                            <div class="col-span-7"><p class=""> &nbsp Max. Sistema de Supressão de Incêndio</p></div>
                        </div>
                        <div class=" md:pl-6  text-xl grid grid-cols-8 items-center">
                            <div class="col-span-1"><p class="text-3xl text-edm-blue3 text-right">6.&nbsp</p></div>
                            <div class="col-span-7"><p class=""> &nbsp Max. BMS do Módulo</p></div>
                        </div>
                        <div class=" md:pl-6  text-xl grid grid-cols-8 items-center">
                            <div class="col-span-1"><p class="text-3xl text-edm-blue3 text-right">7.&nbsp</p></div>
                            <div class="col-span-7"><p class=""> &nbsp BMS do Agrupamento de Baterias</p></div>
                        </div>
                        <div class=" md:pl-6  text-xl grid grid-cols-8 items-center">
                            <div class="col-span-1"><p class="text-3xl text-edm-blue3 text-right">8.&nbsp</p></div>
                            <div class="col-span-7"><p class=""> &nbsp BMS do Sistema</p></div>
                        </div>                            
                    </div>
                </div>
            </section>



<!---Unit Specs cont-->
            <section class="relative z-10 px-12 pb-24" >
                    <div class=" lg:grid text-lg grid-cols-3 max-w-screen-lg gap-12 mx-auto justify-center" >
                        <div class=" bg-[url('assets/imgs/square3.svg')] bg-no-repeat bg-[length:24px_24px] pl-2 my-4">   
                            <p><span class="font-semibold text-2xl">E</span>stes sistemas podem ser usados para regulação de frequência, compensação de tensão, adiamento de transição e gestão da qualidade de energia no sistema elétrico.</p>
                        </div>
                        <div class=" bg-[url('assets/imgs/square2.svg')] bg-no-repeat bg-[length:24px_24px] pl-2 my-4">   
                            <p><span class="font-semibold text-2xl">A</span> integração dos armários num invólucro containerizado garante uma aplicação particularmente fácil. É fácil transportar e instalar os contentores e podem ser posicionados onde necessário.</p>
                        </div>
                        <div class=" bg-[url('assets/imgs/square1.svg')] bg-no-repeat bg-[length:24px_24px] pl-2 my-4">  
                            <p><span class="font-semibold text-2xl">C</span>om base na configuração acima, o sistema pode escalar para praticamente qualquer capacidade de potência e energia multi-KW/MW.</p>
                        </div>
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

