<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex"><!--Retirar wquando ficar live-->
    <link href="output.css" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/swiper@7/swiper-bundle.min.css"/>
    <script src="https://unpkg.com/swiper@7/swiper-bundle.min.js"></script>
    <script src="https://unpkg.com/@lottiefiles/lottie-player@latest/dist/lottie-player.js"></script>
    <script defer src="https://unpkg.com/@alpinejs/intersect@3.x.x/dist/cdn.min.js"></script>
    <script defer src="https://unpkg.com/alpinejs@3.7.0/dist/cdn.min.js"></script>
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

                <header class="z-0 relative flex  h-screen items-end justify-center overflow-hidden "><!-- -mt-16 -->
                    <div class="max-w-screen-xl mx-auto z-30 p-20"> <!---->
                            
                            <button class="bg-black text-white px-4 py-2 mt-10 flex" 
                                    @click="isModalOpen = true">ver vídeo
                                <svg xmlns="http://www.w3.org/2000/svg" class="pl-2 h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                                </svg>
                            </button>

                            <div x-cloak x-show="isModalOpen" 
                                class="absolute inset-0 flex items-center justify-center bg-gray-700 bg-opacity-50">
                                <div    @click.away="isModalOpen = false" 
                                        class="max-w-screen-xl max-h-full">
                                    <div class="flex items-center justify-end">
                                        <svg @click="isModalOpen=false" xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                        </svg>             
                                    </div>
                                    <video autoplay loop muted controls class=" md:p-16 p-6 bg-white ">
                                        <source src="assets/videos/batteries_vid_1080.mp4" type="video/mp4"/>
                                        Your browser does not support the video tag.
                                    </video>
                                </div>
                            </div>   
                    </div>

                    <video autoplay loop muted class="absolute  z-10 w-auto min-w-full min-h-full max-w-none">
                        <source src="assets/videos/batteries_vid.mp4" type="video/mp4"/>
                        Your browser does not support the video tag.
                    </video>
                    
                </header>
<!--END - HEADER-->


<!---APRESENTAÇÃO BATERIAS-->
            <section >
                <div class=" max-w-screen-xl mx-auto md:px-16 px-8 md:py-12 my-12" >
                    <div class=" md:flex"  x-intersect="$el.classList.add('fadeInLtR-class')" >
                        <div class="basis-2/3 "><!--coluna 1-->
                            <div class="md:flex justify-items-center items-center">
                                <svg class="md:w-1/6 w-1/4 " version="1.1" id="Layer_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px"
                                viewBox="0 0 100 100" style="enable-background:new 0 0 100 100;" xml:space="preserve">
                            <!--<style type="text/css">
                                .st0{fill:#38BEE8;}
                            </style>-->
                            <path class="st0" d="M90.93,25.59L50.03,1.97c-0.31-0.18-0.69-0.18-1,0L8.14,25.59c-0.31,0.18-0.5,0.51-0.5,0.87v47.22
                                c0,0.36,0.19,0.69,0.5,0.87l40.9,23.61c0.15,0.09,0.33,0.13,0.5,0.13s0.35-0.04,0.5-0.13l40.9-23.61c0.31-0.18,0.5-0.51,0.5-0.87
                                V26.45C91.43,26.09,91.24,25.76,90.93,25.59z M89.43,27.03v45.41l-9.05-5.08V50.13c0-0.18-0.1-0.34-0.25-0.43l-14.92-8.62V23.85
                                c0-0.18-0.1-0.34-0.25-0.43L50.03,14.8V4.28L89.43,27.03z M34.36,41.95l14.67,8.47v16.94l-14.67,8.47l-14.67-8.47V50.42L34.36,41.95
                                z M49.53,15.66l14.67,8.47v16.95l-14.67,8.47l-14.67-8.47V24.13L49.53,15.66z M50.03,50.42l14.67-8.47l14.67,8.47v16.94l-14.67,8.47
                                l-14.67-8.47V50.42z M49.03,4.28V14.8l-14.92,8.62c-0.15,0.09-0.25,0.25-0.25,0.43v17.23L18.93,49.7c-0.15,0.09-0.25,0.25-0.25,0.43
                                v17.23l-9.05,5.17v-45.5L49.03,4.28z M49.53,96.14L10.14,73.39l9.04-5.16l14.92,8.62c0.08,0.04,0.16,0.07,0.25,0.07
                                s0.17-0.02,0.25-0.07l14.92-8.62l14.92,8.62c0.08,0.04,0.16,0.07,0.25,0.07s0.17-0.02,0.25-0.07l14.93-8.62L89,73.35L49.53,96.14z"
                                />
                            <path class="st0" d="M49.28,43.18c0.08,0.04,0.16,0.07,0.25,0.07s0.17-0.02,0.25-0.07l8.78-5.07c0.15-0.09,0.25-0.25,0.25-0.43
                                V27.54c0-0.18-0.1-0.34-0.25-0.43l-8.78-5.07c-0.15-0.09-0.35-0.09-0.5,0L40.5,27.1c-0.15,0.09-0.25,0.25-0.25,0.43v10.14
                                c0,0.18,0.1,0.34,0.25,0.43L49.28,43.18z M41.25,27.83l8.28-4.78l8.28,4.78v9.56l-8.28,4.78l-8.28-4.78V27.83z"/>
                            <path class="st0" d="M64.96,69.46l8.78-5.07c0.15-0.09,0.25-0.25,0.25-0.43V53.82c0-0.18-0.1-0.34-0.25-0.43l-8.78-5.07
                                c-0.15-0.09-0.35-0.09-0.5,0l-8.78,5.07c-0.15,0.09-0.25,0.25-0.25,0.43v10.14c0,0.18,0.1,0.34,0.25,0.43l8.78,5.07
                                c0.08,0.04,0.16,0.07,0.25,0.07S64.88,69.51,64.96,69.46z M56.43,63.67v-9.56l8.28-4.78l8.28,4.78v9.56l-8.28,4.78L56.43,63.67z"/>
                            <path class="st0" d="M25.33,64.39l8.78,5.07c0.08,0.04,0.16,0.07,0.25,0.07s0.17-0.02,0.25-0.07l8.78-5.07
                                c0.15-0.09,0.25-0.25,0.25-0.43V53.82c0-0.18-0.1-0.34-0.25-0.43l-8.78-5.07c-0.15-0.09-0.35-0.09-0.5,0l-8.78,5.07
                                c-0.15,0.09-0.25,0.25-0.25,0.43v10.14C25.08,64.14,25.17,64.3,25.33,64.39z M26.08,54.11l8.28-4.78l8.28,4.78v9.56l-8.28,4.78
                                l-8.28-4.78V54.11z"/>
                            <animate attributeName="fill" values="#36BCE7;#A671B0;#E6503D;#A68DB7;#36BCE7" dur="1s" repeatCount="indefinite" />
                                </svg>
                                <h1 class="text-gray-500 font-light text-3xl pl-6 py-8">As nossas baterias</h1>
                            </div>
                            <div>
                                <p class="pt-4 text-lg md:pl-36 pl-8">
                                    A edmtech desenvolve e produz baterias costumizadas. </br>Desde o desenvolvimento à produção, a edm.batteries tem criado soluções nas mais variadas áreas. 
                                    Juntamente com a bateria, a edmtech desenvolve os BMS (Battery Management System), a electrónica e as caixas à sua medida.
                                </p>
                            </div>                            
                        </div>                        
                    </div>                   
                </div>             
            </section>

            <section class="md:grid grid-cols-3" >
                <img src="assets/imgs/bat_01.jpg" alt="">
                <img src="assets/imgs/bat_02.jpg" alt="">
                <img src="assets/imgs/bat_03.jpg" alt="">
            </section>
<!---END-APRESENTAÇÃO BATERIAS-->


            

<!--CINCO CARACTERÍSTICAS BATERIAS-->
            <div class="pb-36 pt-12 md:px-12">
                <div class=" max-w-screen-xl mx-auto " >
                    <div class="md:grid grid-cols-3 justify-between lg:px-36 gap-x-4">
                        <div class="mx-auto text-center pt-12 w-80 md:w-full xl:px-12"><!--coluna-->
                            <img class="mx-auto pb-4 " src="assets/imgs/bat_icons-23.png" alt="">
                            <h1 class="text-lg text-gray-900 py-4">Baterias Costumizadas</h1>
                            <p class="py-2">A EDMTECH produz baterias de lítio totalmente costumizáveis e adaptadas às necessidades do cliente.</p>
                        </div><!--coluna-->
                        <div class="mx-auto text-center pt-12 w-80 md:w-full xl:px-12">
                            <img class="mx-auto pb-4 " src="assets/imgs/bat_icons-24.png" alt="">
                            <h1 class="text-lg text-gray-900 py-4">A Melhores Marcas</h1>
                            <p class="py-2">Utilizamos as melhores marcas na produção das baterias que necessita.</p>
                        </div><!--coluna-->
                        <div class="mx-auto text-center pt-12 w-80 md:w-full xl:px-12">
                            <img class="mx-auto pb-4 " src="assets/imgs/bat_icons-25.png" alt="">
                            <h1 class="text-lg text-gray-900 py-4">Controlo da Qualidade</h1>
                            <p class=" py-2">Fazemos um Controlo de Qualidade de 100% das peças que saiem das nossas instalações.</p>
                        </div>
                    </div>                     
                </div>
                <div class="max-w-screen-xl mx-auto " >
                    <div class="md:grid grid-cols-2 justify-between lg:px-64 gap-x-4">
                        <div class="mx-auto text-center pt-12 w-80 md:w-full  xl:px-12"><!--coluna-->
                            <img class="mx-auto pb-4 w-1/3" src="assets/imgs/bat_icons-03t.png" alt="">
                            <h1 class="text-lg text-gray-900 py-4">Internet of Things</h1>
                            <p class="py-2">As nossas baterias podem integrar qualquer tipo de tecnologia IoT necessária.</p>
                        </div><!--coluna-->
                        <div class="mx-auto text-center pt-12 w-80 md:w-full  xl:px-12">
                            <img class="mx-auto pb-4 w-1/3" src="assets/imgs/bat_icons-02t.png" alt="">
                            <h1 class="text-lg text-gray-900 py-4">Made in Europe</h1>
                            <p class="py-2">As nossas baterias são projectadas e fabricadas na Europa, próximas de si, com segurança.</p>
                        </div><!--coluna-->
                        
                    </div>                     
                </div>
            </div>   
<!--END-CINCO CARACTERÍSTICAS BATERIAS-->


<!--BMS-->
            <div class="bg-edm-blue3">
                <div class="max-w-screen-xl mx-auto md:px-12">
                    <div class="md:grid grid-cols-2">
                        <div class="text-gray-200 px-12 py-16">
                            <h2 class="text-3xl">BMS</h2>
                            <h1 class="text-xl">Battery Management System</h1>
                            <p class="py-8">
                                O BMS é o sistema electrónico que gere uma bateria recarregável. É responsável por comunicar dados sobre carregamentos, monitorizar os valores da voltagem, temperatura, corrente, saúde da bateria, ciclos de vida, etc. O BMS é parte integral de uma bateria e a edmtech desenvolve e produz todo o sistema, da bateria ao BMS.
                            </p>
                        </div>
                        <div x-intersect="$el.classList.add('fadeInRtL-class')">
                            <img src="assets/imgs/bat_bms.jpg" alt="">
                        </div>
                    </div>
                </div>
            </div>
<!--END - BMS-->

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

<!--PATROCÍNIOS-->
            <section class="relative z-10 bg-white " >

            <?php
                    include('apoios.html')
                ?>

            </section>
<!--END-PATROCÍNIOS-->
        </main>
    </div>
<!--FOOTER-->
    <?php
        include('footer.html')
    ?>
<!--END-FOOTER-->
    
<!--SCRIPTS-->


 <script src="scripts.js"></script> 
</body>
</html>

