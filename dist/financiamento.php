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


    <title>edmtech | Contactos</title>
    <link rel="icon" type="image/x-icon" href="assets/imgs/favicon-07-1-32x32.png">

    
</head>
<body   x-data="{navbarOpen: false, scrolledFromTop: true}"  
        class="font-sora font-normal text-sm w-full text-edm-gray1 relative z-1 min-h-screen bg-white"> <!--comentado @scroll.window="window.pageYOffset > 60 ? scrolledFromTop = true : scrolledFromTop = false"-->
        
        <div class="fixed w-screen bg-black bg-opacity-0 z-50 transition duration-100" :class="{'bg-opacity-50': scrolledFromTop}" > <!--MENU-->
            <?php
                include("menu.html")
            ?>
        </div>

        <main class="relative z-10 bg-white ">



            <section class="flex text-base h-screen">
                <div class="md:max-w-screen-xl mx-auto py-24 p-8 md:px-36 mt-36 md:mt-48">

                    <h3 class="text-5xl font-semibold text-gray-800 mb-8">Apoios</h3>
                    <p class="text-gray-500 mb-2 font-light">Cofinanciado por</p>
                    <img class="w-1/2" src="assets/imgs/financiamento.png" alt="">
                    <div  class="mt-8">
                        <p class="mb-2"><span class="font-semibold">Designação do projeto​:</span> INOVAÇÃO PRODUTIVA: COVID19</p>
                        <p class="mb-2"><span class="font-semibold">Código do projeto:</span> CENTRO-02-08B9-FEDER-049192</p>
                        <p class="mb-2"><span class="font-semibold">Objetivo principal:</span> Reforçar a competitividade das PME</p>
                        <p class="mb-2"><span class="font-semibold">Região de intervenção:</span> Centro</p>
                        <p class="mb-2"><span class="font-semibold">Entidade beneficiária: </span> EDMTECH</p> 
                        <p class="mb-2"><span class="font-semibold">Data de aprovação:</span> 09-07-2020</p>
                        <p class="mb-2"><span class="font-semibold">Data de início:</span> 14-07-2020</p>
                        <p class="mb-2"><span class="font-semibold">Data de conclusão:</span> 14-01-2021</p>
                        <p class="mb-2"><span class="font-semibold">Custo total elegível:</span> 472.673,08€</p>
                        <p class="mb-2"><span class="font-semibold">Apoio financeiro da União Europeia:</span> FEDER – 378.138,46 EUR</p>
                        <p class="mb-2"><span class="font-semibold">Objetivos, atividades e resultados esperados/atingidos:</span> Produção de Robots de desinfeção a Ultra Violetas, ozono e vaporização de desinfeção.</p> 
                    </div>

                </div>

            </section>
            
<!--             <section class="relative z-10 bg-white " >


            </section>END-PATROCÍNIOS--> 
            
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
            include('footer.php')
    ?>
<!--END-FOOTER-->    

<!--SCRIPTS-->
    <script src="scripts.js"></script> 
</body>
</html>

