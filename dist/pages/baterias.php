

<!DOCTYPE html>
<html lang="pt">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="Desenvolvemos e p+roduzimos soluções de storage de energia à medida para Mobilidade Leve, Smart Cities e Indústria.">
    <link href="../output.css" rel="stylesheet">
    <script src="https://unpkg.com/@lottiefiles/lottie-player@latest/dist/lottie-player.js"></script>


    <title>edmtech | Baterias</title>
    <link rel="icon" type="image/x-icon" href="../assets/imgs/favicon-07-1-32x32.png">
    
</head>
<body   x-data="{navbarOpen: false, scrolledFromTop: false, isModalOpen: false}"  
        @scroll.window="window.pageYOffset > 60 ? scrolledFromTop = true : scrolledFromTop = false" 
        class="font-sora font-normal text-sm w-full text-edm-gray1"
        x-on:keydown.escape="isModalOpen=false"> <!--comentado @scroll.window="window.pageYOffset > 60 ? scrolledFromTop = true : scrolledFromTop = false"-->

<!--MENU-->
        <div class="fixed w-screen bg-black bg-opacity-0 z-50 transition duration-100" :class="{'bg-opacity-50': scrolledFromTop}" > <!--navigation full width   :class="{'h-24': !scrolledFromTop, 'h-12': scrolledFromTop}"-->
        <?php
                include("./components/menu.html")
            ?>
        </div>
<!--END - MENU-->
        <main class="relative z-10 bg-white ">
<!--HEADER-->
            <header class="z-0 relative flex  h-[60vh] justify-center overflow-hidden items-center"><!-- -mt-16 -->

                <video autoplay loop muted class="absolute z-10 w-auto min-w-full min-h-full max-w-none">
                    <source src="../assets/videos/batteries_vid-blue.mp4" type="video/mp4"/>
                    Your browser does not support the video tag.
                </video>
            </header>   
<!--END - HEADER-->

<!--INTRO--->
            <section class="">
                <div class="relative z-10 md:grid grid-cols-2 max-w-screen-xl mx-auto items-center -mt-64 bg-white pt-8 pl-16 pb-24" >
                    <div class=" ">
                        <h2 class="font-semibold text-5xl  text-black -mr-36 z-20">
                            Dizemos "ciclos de vida" porque as baterias são entidades com vida.
                        </h2>
                        <p class="mt-8 text-lg font-light leading-relaxed">
                            <!-- Com uma década de experiência no desenvolvimento de soluções eletrónicas para smart cities, indústria e mobilidade, direcionámos o nosso conhecimento para soluções inovadoras em armazenamento energético. 
                            Esta especialização permite-nos criar produtos de excelência, graças à compreensão profunda da integração das baterias em diversos sistemas eletrónicos. -->
                            As baterias dão vida aos sistemas que integram. </br>A nossa experência em electrónica percebe essa ligação como ninguém.
                                                     
                        </p>
                    </div>
                    <div class="z-10  -md:ml-12 bg-white">
                        <video autoplay loop muted>
                            <source src="../assets/videos/home_waves.mp4" type="video/mp4">
                            Your browser does not support the video tag.
                        </video>                                                    
                    </div>
                </div>             
            </section>
    <!--END OF INTRO-->

<!--3 TYPES -->
            <section class="max-w-screen-xl mx-auto px-8 -mt-6 mb-16" >
                <div class="mb-24">
                    <div class="grid grid-cols-5 z-30">        
                        <img class="col-span-2 shadow-[0_20px_30px_-20px_rgba(0,0,0,0.5)]  z-30" src="../assets/imgs/2148225852.webp" />
                        <div class="text-5xl font-light col-span-3 border-t text-black border-black relative mt-12 -ml-12 z-30 pl-20 pt-4">
                            <div class=" pr-48">
                                <h1 class="text-5xl font-light" >light mobility batteries</h1>
                                <div class="grid mb-12 ">
                                    <div class=" text-lg pt-8 ">
                                        <p>
                                            Lorem ipsum dolor sit, amet consectetur adipisicing elit. Totam ea expedita accusamus modi iusto, eaque, vitae ullam nobis eveniet, quisquam ab obcaecati corporis. 
                                        </p>
                                        <button class="text-white bg-edm-blue3 px-5 py-2 my-6  flex w-max rounded-full text-lg self-end">
                                            learn more
                                            <svg xmlns="http://www.w3.org/2000/svg" class="pl-2 h-8 w-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                                            </svg>
                                        </button>
                                    </div>
                                </div>
                            </div> 
                            <div class="relative z-40 -ml-48 grid grid-cols-3 mt-16">
                                <div class="">
                                    <img class="block mt-8" src="/edmtech41/dist/assets/imgs/areas_labs_cover.webp" alt="">
                                    <p class="absolute bottom-0 left-0 bg-black text-sm text-white px-2 z-10 inline-block">development lab</p>
                                </div>
                                <div class="">
                                    <img class="block mt-8" src="/edmtech41/dist/assets/imgs/prod_01.jpg" alt="">
                                    <p class="absolute bottom-0 left-0 bg-black text-sm text-white px-2 z-10 inline-block">production line</p>
                                </div>
                                <div class="">
                                    <img class="block mt-8" src="/edmtech41/dist/assets/imgs/battery_cylindrical_01" alt="">
                                    <p class="absolute bottom-0 left-0 bg-black text-sm text-white px-2 z-10 inline-block">showroom</p>
                                </div>
                            </div> 
                        </div>
                    </div>
                    
                </div>

                

                <div class="grid grid-cols-5 my-36">        
                    <div class="text-5xl font-light col-span-3  text-black relative mt-12 -mr-12  z-30">
                        <div class="ml-12 border-black border-t pt-4">
                            <h1 class="text-5xl font-light" >industrial use batteries</h1>
                            <div class="grid grid-cols-3 ">
                                <div class=" text-lg pt-8 col-span-2">
                                    <p>
                                        Lorem ipsum dolor sit, amet consectetur adipisicing elit. Totam ea expedita accusamus modi iusto, eaque, vitae ullam nobis eveniet, quisquam ab obcaecati corporis. 
                                    </p>
                                    <button class="rounded-full text-white text-lg bg-edm-orange px-5 py-2 my-6 flex w-max">
                                        learn more
                                        <svg xmlns="http://www.w3.org/2000/svg" class="pl-2 h-8 w-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        
                            <div class="relative z-40 grid grid-cols-3 mt-24 mb-6 -mr-36">
                                <div class="">
                                    <img class="block mt-8" src="/edmtech41/dist/assets/imgs/areas_labs_cover.webp" alt="">
                                    <p class="absolute bottom-0 left-0 bg-black text-sm text-white px-2 z-10 inline-block">development lab</p>
                                </div>
                                <div class="relative">
                                    <img class="block mt-8" src="/edmtech41/dist/assets/imgs/prod_01.jpg" alt="">
                                    <p class="absolute bottom-0 left-0 bg-black text-sm text-white px-2 z-10 inline-block">production line</p>
                                </div>
                                <div class="relative">
                                    <img class="block mt-8" src="/edmtech41/dist/assets/imgs/battery_cylindrical_01" alt="">
                                    <p class="absolute bottom-0 left-0 bg-black text-sm text-white px-2 z-10 inline-block">showroom</p>
                                </div>
                            </div>
                        </div>
                    </div>
                    <img class="col-span-2 shadow-[0_20px_30px_-20px_rgba(0,0,0,0.5)]  " src="../assets/imgs/pexels-aan-amrin-383798812-14998735.webp" />
                </div>

                <div class="mb-24">
                    <div class="grid grid-cols-5 z-30">        
                        <img class="col-span-2 shadow-[0_20px_30px_-20px_rgba(0,0,0,0.5)]  z-30" src="../assets/imgs/2148225852.webp" />
                        <div class="text-5xl font-light col-span-3 border-t text-black border-black relative mt-12 -ml-12 z-30 pl-20 pt-4">
                            <div class=" pr-48 mb-12">
                                <h1 class="text-5xl font-light" >ess residential</h1>
                                <div class="grid  ">
                                    <div class=" text-lg pt-8 ">
                                        <p>
                                            Lorem ipsum dolor sit, amet consectetur adipisicing elit. Totam ea expedita accusamus modi iusto, eaque, vitae ullam nobis eveniet, quisquam ab obcaecati corporis. 
                                        </p>
                                        <button class="text-white bg-edm-blue2 px-5 py-2 my-6 flex w-max rounded-full text-lg self-end">
                                            learn more
                                            <svg xmlns="http://www.w3.org/2000/svg" class="pl-2 h-8 w-8 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3" />
                                            </svg>
                                        </button>
                                    </div>
                                </div>
                            </div> 
                            <div class="relative z-40 -ml-48 grid grid-cols-3 mt-24">
                                <div class="">
                                    <img class="block mt-8" src="/edmtech41/dist/assets/imgs/areas_labs_cover.webp" alt="">
                                    <p class="absolute bottom-0 left-0 bg-black text-sm text-white px-2 z-10 inline-block">ESS Industria</p>
                                </div>
                                <div class="">
                                    <img class="block mt-8" src="/edmtech41/dist/assets/imgs/prod_01.jpg" alt="">
                                    <p class="absolute bottom-0 left-0 bg-black text-sm text-white px-2 z-10 inline-block">e-GPU's</p>
                                </div>
                                <div class="">
                                    <img class="block mt-8" src="/edmtech41/dist/assets/imgs/battery_cylindrical_01" alt="">
                                    <p class="absolute bottom-0 left-0 bg-black text-sm text-white px-2 z-10 inline-block">Forklift</p>
                                </div>
                            </div> 
                        </div>
                    </div>
                    
                </div>


            </section>
    <!--END OF 3 TYPES -->
    


<!--PRODUCTS-->
            <section class="relative z-10  py-8 bg-gray-100" >
                <?php
                    include('../pages/components/products.php')
                ?>
            </section>
    <!--END OF PRODUCTS-->



<!--7 CARACTERÍSTICAS BATERIAS-->
            <div class="pb-24 md:px-12 pt-12 -mt-8 z-10 relative text-gray-100 bg-cover bg-center" 
                style="background-image: linear-gradient(rgba(0, 72, 118, 0.8), rgba(0, 72, 118, 0.8)), url('../assets/imgs/battery_cylindrical_01.jpg');">
                <div class=" max-w-screen-xl mx-auto lg:px-64 " >
                    <div class="md:grid grid-cols-2 justify-between  ">
                        <div class="mx-auto text-center pt-8 w-4/5  " ><!--coluna-->
                            <img class="mx-auto pb-4 " src="../assets/imgs/bat_icons-23.png" alt="">
                            <h1 class="text-lg  py-2 font-semibold">Baterias Customizadas</h1>
                            <p class="">A EDMTECH produz baterias de lítio totalmente custumozáveis e adaptadas às necessidades do cliente.</p>
                        </div><!--coluna-->
                        <div class="mx-auto text-center pt-8 w-4/5 "  >
                            <img class="mx-auto pb-4 " src="../assets/imgs/bat_icons-24.png" alt="">
                            <h1 class="text-lg  py-2 font-semibold">A Melhores Marcas</h1>
                            <p class="">Utilizamos as melhores marcas na produção das baterias que necessita.</p>
                        </div><!--coluna-->
                    </div>                     
                </div>
                <div class="max-w-screen-xl mx-auto " >
                    <div class="md:grid grid-cols-3 justify-between lg:px-36 ">
                        <div class="mx-auto text-center pt-8 w-3/5  "  ><!--coluna-->
                            <img class="mx-auto pb-4 w-1/3" src="../assets/imgs/bat_icons-03t.png" alt="">
                            <h1 class="text-lg  py-2 font-semibold">Internet of Things</h1>
                            <p class="">As nossas baterias podem integrar qualquer tipo de tecnologia IoT necessária.</p>
                        </div><!--coluna-->
                        <div class="mx-auto text-center pt-8 w-3/5 "  >
                            <img class="mx-auto pb-4 w-1/3" src="../assets/imgs/bat_icons-02t.png" alt="">
                            <h1 class="text-lg  py-2 font-semibold">Made in Europe</h1>
                            <p class="">As nossas baterias são projectadas e fabricadas na Europa, próximas de si, com segurança.</p>
                        </div><!--coluna-->
                        <div class="mx-auto text-center pt-8 w-3/5 "  >
                            <img class="mx-auto pb-4 w-1/3" src="../assets/imgs/bat_icons-6-01.png" alt="">
                            <h1 class="text-lg  py-2 font-semibold">Certificações </h1>
                            <p class="">As nossas baterias são certificadas por laboratórios de referência para os mais variados mercados.</p>
                        </div><!--coluna-->
                    </div>                     
                </div>
                <div class=" max-w-screen-xl mx-auto" >
                    <div class="md:grid grid-cols-2 justify-between lg:px-64   ">
                        <div class="mx-auto text-center pt-8 w-3/5 "  >
                            <img class="mx-auto pb-4 " src="../assets/imgs/service.png" alt="">
                            <h1 class="text-lg  py-2 font-semibold">Serviço Pós-Venda</h1>
                            <p class="">Utilizamos as melhores marcas na produção das baterias que necessita.</p>
                        </div><!--coluna-->
                        <div class="mx-auto text-center pt-8 w-3/5 "  >
                            <img class="mx-auto pb-4 " src="../assets/imgs/bat_icons-25.png" alt="">
                            <h1 class="text-lg  py-2 font-semibold">Controlo da Qualidade</h1>
                            <p class="">Fazemos um Controlo de Qualidade de 100% das peças que saiem das nossas instalações.</p>
                        </div>
                    </div>                     
                </div>
            </div>   
<!--END-7 CARACTERÍSTICAS BATERIAS-->

<!--PROJECT FORM-->
            <section class="relative z-10 bg-gray-100 py-12" >
                <div class="md:max-w-screen-xl mx-auto px-48 ">
                    <h2 class="text-4xl py-2 text-gray-800">Diga-nos o que precisa </h2>
                    <h1 class="py-2 mb-8 text-gray-800">Prometemos ser breves na resposta</h1>
                    <?php
                        include('./components/batteries-form.html')
                    ?>
                </div>
            </section>            
<!--END PROJECT FORM-->
            <?php 
                include('../pages/components/battery-types.html')
            ?>

            <div class="grid grid-cols-5">
                <div class="border-t-4 border-edm-red"></div>   
                <div class="border-t-4 border-edm-orange"></div>
                <div class="border-t-4 border-edm-blue2"></div>
                <div class="border-t-4 border-edm-blue3"></div>
                <div class="border-t-4 border-y-edm-blue4"></div>
            </div>


        </main>

<!--FOOTER-->
    <?php
        include('./components/footer.php')
    ?>
<!--END-FOOTER-->
    
<!--SCRIPTS-->

    <script type="module "src="../js/scripts.js"></script> 

</body>
</html>

