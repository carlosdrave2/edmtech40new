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

    <title>edmtech | Carreiras</title>
    <link rel="icon" type="image/x-icon" href="assets/imgs/favicon-07-1-32x32.png">

    
</head>
<body x-data="{navbarOpen: false, scrolledFromTop: false}"  @scroll.window="window.pageYOffset > 60 ? scrolledFromTop = true : scrolledFromTop = false" class="font-sora font-normal text-sm w-full text-edm-gray1"> <!--comentado @scroll.window="window.pageYOffset > 60 ? scrolledFromTop = true : scrolledFromTop = false"-->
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
            <header class="flex flex-row items-center bg-edm-blue4 h-[50vh]">
                <div class="md:max-w-screen-xl w-full mx-auto"> <!---->
                    <div class="md:flex md:justify-between md:px-24">
                        <h2 class="p-8  text-5xl text-white font-medium ">
                            <p>Carreiras</p>
                        </h2>
                        <img src="assets/imgs/contacts_header.png" alt="">
                    </div>    
                </div>
            </header>
<!--END - HEADER-->


<!--CONTACTOS-->
            <section class="relative z-10 bg-gray-100 " >
                <div class="md:max-w-screen-xl mx-auto md:grid grid-cols-2 gap-8 py-36">
                    <div class="p-12 bg-white">
                        <p class="text-2xl font-light ">Engenheiro de Electrónica</p>
                                                    
                            <p class="text-md pt-4 text-slate-400">Oiã | Tempo inteiro</p>
                                                
                            <p class="text-md pt-4 font-semibold text-edm-blue4">Um dia típico</p>
                        
                            <p class="text-md pt-4">Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book.</p>
                        
                            <ul class="pt-4">
                                <li> — Desafio 2 </li>
                                <li> — Desafio 3 </li>
                                <li> — Desafio 4 </li>
                                <li> — Desafio 5 </li>
                            </ul>                            
                        
                            <p class="text-md pt-4 font-semibold text-edm-blue3">O que precisamos</p>
                        
                            <p class="text-md pt-4">Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book.</p>
                        
                            <ul class="pt-4">
                                <li> — Curso 2 </li>
                                <li> — Experiência 3 </li>
                                <li> — Software 4 </li>
                            </ul>                            
                                                
                            <p class="text-md pt-4 font-semibold text-edm-red">O que vais encontrar</p>
                        
                            <p class="text-md pt-4">Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book.</p>
                        
                            <ul class="pt-4">
                                <li> — Tarefa 3 </li>
                                <li> — Tarefa 4 </li>
                                <li> — Tarefa 5 </li>
                            </ul>                            
                        </p>
                        
                    </div>
                    <div class="p-12 bg-white">
                        <p class="text-2xl font-light ">Engenheiro de Electrónica</p>
                                                    
                            <p class="text-md pt-4 text-slate-400">Oiã | Tempo inteiro</p>
                                                
                            <p class="text-md pt-4 font-semibold text-edm-blue4">Um dia típico</p>
                        
                            <p class="text-md pt-4">Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book.</p>
                        
                            <ul class="pt-4">
                                <li> — Desafio 2 </li>
                                <li> — Desafio 3 </li>
                                <li> — Desafio 4 </li>
                                <li> — Desafio 5 </li>
                            </ul>                            
                        
                            <p class="text-md pt-4 font-semibold text-edm-blue4">O que precisamos</p>
                        
                            <p class="text-md pt-4">Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book.</p>
                        
                            <ul class="pt-4">
                                <li> — Curso 2 </li>
                                <li> — Experiência 3 </li>
                                <li> — Software 4 </li>
                            </ul>                            
                                                
                            <p class="text-md pt-4 font-semibold text-edm-blue4">O que vais encontrar</p>
                        
                            <p class="text-md pt-4">Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since the 1500s, when an unknown printer took a galley of type and scrambled it to make a type specimen book.</p>
                        
                            <ul class="pt-4">
                                <li> —  </li>
                                <li> — Tarefa 3 </li>
                                <li> — Tarefa 4 </li>
                                <li> — Tarefa 5 </li>
                            </ul>                            
                        </p>
                        
                    </div>
                    
                </div>
                <div class="pt-24 " >
                    <a class=" " href="https://www.google.com/maps/place/Engenho+de+Mestre,+LDA+-+EDM/@40.5392792,-8.532875,15.5z/data=!4m5!3m4!1s0xd23a6e1deae62f5:0xe7a17253ec39621e!8m2!3d40.5391826!4d-8.5284677">
                        <img class="object-none  h-[75vh] w-full" src="assets/imgs/home_map_1.png" alt="">
                    </a>
                </div>
            </section>
            
<!--END-CONTACTOS-->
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
                            <a href="batteries.php"><svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8  text-white " fill="none" viewBox="0 0 24 24" stroke="currentColor">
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

