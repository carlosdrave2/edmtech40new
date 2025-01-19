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

    <title>edmtech | Áreas de Atuação</title>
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
            <header class="bg-edm-blue1 py-24">
                <div class=" ">
                    <div class="md:flex md:h-[80vh] justify-center items-center">
                        <div class="flex basis-1/2 justify-end" >
                            <lottie-player class="md:-mr-24" src="https://assets6.lottiefiles.com/packages/lf20_ss0n5hmz.json" background="transparent"  speed="1"  style="width:600px; height:600px;" loop autoplay>
                            </lottie-player>
                        </div>
                        <div class="z-10 basis-1/2 pl-24 md:pl-0">
                            <h2 class="p-8  text-3xl text-white font-medium ">
                                <p>áreas de atuação</p>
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
                                <p class="pt-2 leading-relaxed">Na génese da edmtech está a inovação tecnológica, a criatividade, e o desafio de questionar as premissas atuais. Antes de perguntarmos "Como", perguntamos "Porque não"?
                                </br>A edm.labs é o início de quase todos os projectos, é o nosso laboratório onde rapidamente cruzamos os nossos saberes nas áreas da electrónica, mecânica e design.</p>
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
                                <p class="pt-2 leading-relaxed">A ligação da edm à indústria é incontornável. Falamos a mesma língua, enfrentamos os mesmos desafios e partilhamos as vitórias.
                                </br>A edm.industry é o braço da edm que gere os projectos directamente ligados à indústria, projectos que têm sempre necessidades e exigências específicas, e objectivos únicos.</p>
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

                <div id="smartcities">
                    <div class="md:max-w-screen-lg  mx-auto md:pb-24 pb-12  pt-36">
                        <lottie-player  class="h-96  md:h-auto md:-mt-24 " x-intersect="$el.classList.add('fadeUp-class')" src="https://assets9.lottiefiles.com/packages/lf20_kjvoj449.json" background="transparent"  speed="1"  loop autoplay>
                        </lottie-player>
                        <h1 class="md:text-8xl text-6xl pl-12 font-extralight md:-mt-36 tracking-tighter text-gray-500" x-intersect="$el.classList.add('fadeInLtR-class')">smartcities</h1>
                    </div>
                    <div class="h-[80vh] bg-cover relative bg-fixed" style="background-image: url(assets/imgs/areas_smartcities_cover.jpg)" >
                        <div class="md:max-w-screen-xl mx-auto flex md:justify-end" x-intersect="$el.classList.add('fadeUp-class')">
                            <div class="lg:w-1/3 md:w-1/2 border-t-4 border-edm-blue2 bg-gray-900/50 text-gray-200 text-base p-12 md:-mt-12 m-12 ">
                                <img src="assets/imgs/logos_areas_smartcities.png" alt="">
                                <p class="pt-2 leading-relaxed">As cidades são organizações cada vez mais vivas.
                                    As parcerias que a edmtech tem desenvolvido com câmaras e outras entidades, têm como objectivo melhorar a qualidade de vida dos nossos cidadãos.
                                </br>Os projectos edm.smartcities são projectos inovadores, com um impacto enorme no nosso dia-a-dia.</p>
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

                <div id="mobility">
                    <div class="md:max-w-screen-lg  mx-auto md:pb-24 pb-12  pt-36">
                        <lottie-player  class="h-96  md:h-auto md:-mt-24 " x-intersect="$el.classList.add('fadeUp-class')" src="https://assets1.lottiefiles.com/packages/lf20_qnn12hco.json" background="transparent"  speed="1"  loop autoplay>
                        </lottie-player>
                        <h1 class="md:text-8xl text-6xl pl-12 font-extralight md:-mt-36 tracking-tighter text-gray-500" x-intersect="$el.classList.add('fadeInLtR-class')">mobility</h1>
                    </div>
                    <div class="h-[80vh] bg-cover relative bg-fixed" style="background-image: url(assets/imgs/areas_mobility_cover.jpg)" >
                        <div class="md:max-w-screen-xl mx-auto flex md:justify-end" x-intersect="$el.classList.add('fadeUp-class')">
                            <div class="lg:w-1/3 md:w-1/2 border-t-4 border-edm-blue4 bg-gray-900/50 text-gray-200 text-base p-12 md:-mt-12 m-12 ">
                                <img src="assets/imgs/logos_areas_mobility.png" alt="">
                                <p class="pt-2 leading-relaxed">Os projectos de mobilidade urbana são projectos multidisciplinares, complexos, com múltiplos parceiros. Ao longo dos anos, a edmtech tem desenvolvido uma rede de parceiros e know-how capaz de implementar com sucesso sistemas de mobilidade eficazes e amigas do ambiente.
                                </br>A edm.mobility tem já projectos implementados com sucesso em várias cidades, e esse número continua a crescer.</p>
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

                <div id="baterias">
                    <div class="md:max-w-screen-lg  mx-auto md:pb-24 pb-12  pt-36">
                        <lottie-player  class="h-96  md:h-auto md:-mt-24 " x-intersect="$el.classList.add('fadeUp-class')" src="https://assets7.lottiefiles.com/packages/lf20_gtt4jaw5.json" background="transparent"  speed="1"  loop autoplay>
                        </lottie-player>
                        <h1 class="md:text-8xl text-6xl pl-12 font-extralight md:-mt-36 tracking-tighter text-gray-500" x-intersect="$el.classList.add('fadeInLtR-class')">batteries</h1>
                    </div>
                    <div class="h-[80vh] bg-cover relative bg-fixed" style="background-image: url(assets/imgs/areas_batteries_cover.jpg)" >
                        <div class="md:max-w-screen-xl mx-auto flex md:justify-end" x-intersect="$el.classList.add('fadeUp-class')">
                            <div class="lg:w-1/3 md:w-1/2 border-t-4 border-edm-blue3 bg-gray-900/50 text-gray-200 p-12 md:-mt-12 m-12 ">
                                <img src="assets/imgs/logos_areas_batteries.png" alt="">
                                <p class="pt-2 leading-relaxed  text-base">A edm.batteries desenvolve e produz de forma autónoma baterias com as mais variadas especificações.</br>
                                    O desenvolvimento e produção de baterias customizadas abre portas a muitas soluções inovadoras e, a cada dia, apresenta-se como uma solução ideal para inúmeros sistemas, quer seja nas áreas da mobilidade, indústria, smart cities, etc.
                                </p>
                                <a href="baterias.php">
                                    <button class="bg-edm-blue3 text-white px-4 py-2 mt-8 flex " >saber mais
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

