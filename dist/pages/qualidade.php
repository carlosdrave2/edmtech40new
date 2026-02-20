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

    <title>edmtech | Qualidade</title>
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



            <section class="flex text-base ">
                <div class="md:max-w-screen-xl mx-auto p-8 pt-24 pb-36 md:px-36 mt-12 md:mt-24">

                    <h2 class="text-5xl font-semibold text-gray-800 ">Sistema de Gestão da Qualidade</h3></br>

                    <h3 class="text-3xl font-semibold text-gray-800 ">Missão e Valores</h3></br>

                    <div class="mt-8">
                        <p>A EDMTECH é guiada por um conjunto de valores que define o séc XXI: defesa do ambiente, otimização de recursos e melhoria da qualidade de vida. Os nossos clientes podem contar sempre com canais de comunicação abertos, preços competitivos e inovação.</p>
                        <h4 class="font-light"></h4>
                    </div>

                    <h3 class="text-5xl font-semibold text-gray-800 ">Sistema de Gestão da Qualidade</h3></br>

                    <div  class="mt-8">
                        
                         
                        <p>A Política da Qualidade da EDMTECH é transversal a toda a empresa e envolve todos(as) os(as) colaboradores(as), assentando nos seguintes princípios fundamentais:</p></br>

                        <h2 ><span class="font-semibold">1. Foco no cliente</span></h2></br>
                        
                        <p> · Na busca da excelência dos serviços que prestamos (antecipação das necessidades do mercado, personalização e diferenciação, confiança, sigilo e confidencialidade);</p>

                        <p> · No cumprimento de todos os requisitos aplicáveis aos produtos;</p>

                        <p> · Na ajuda, na resolução de problemas e constrangimentos que surjam;</p>

                        <p> · No respeito pelos prazos delineados;</p></br>
 
                        <h2 ><span class="font-semibold">2. Compromisso e Competência da nossa equipa</span></h2></br>

                        <p>Acreditamos que o melhor trabalho é aquele que é feito em equipa, por isso procuramos:</p>

                        <p> · Criar uma equipa que se complementa, respeita e partilha conhecimentos de forma a prestar o melhor serviço;</p>

                        <p> · Estabelecer mecanismos de monitorização e melhoria contínua das nossas atividades;</p>

                        <p> · O compromisso de todos os Colaboradores, através da comunicação interna, da promoção do desenvolvimento de competências, da motivação para a melhoria contínua e do reconhecimento do desempenho individual e coletivo.</p></br>

                        <h2 ><span class="font-semibold">3. Envolvimento e Competência dos fornecedores e parceiros</span></h2></br>

                        <p>Pautar as relações que mantemos com os nossos fornecedores e entidades externas por uma lógica de parceria, sensibilizando-os para a importância da sua contribuição para o desempenho da empresa.</p>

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

