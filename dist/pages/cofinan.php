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

    <title>edmtech | Projetos</title>
    <link rel="icon" type="image/x-icon" href="assets/imgs/favicon-07-1-32x32.png">
    
</head>
<body   x-data="{navbarOpen: false, scrolledFromTop: true}"  
        class="font-sora font-normal text-sm w-full text-edm-gray1 relative z-1 min-h-screen bg-white"> <!--comentado @scroll.window="window.pageYOffset > 60 ? scrolledFromTop = true : scrolledFromTop = false"-->
        
        <div class="fixed w-screen bg-black bg-opacity-0 z-50 transition duration-100" :class="{'bg-opacity-50': scrolledFromTop}" > <!--MENU-->
            <?php
                include("menu.html")
            ?>
        </div>

        <main  class="relative z-10 bg-white ">

        <section class="py-12">
                <div class="md:max-w-screen-xl mx-auto md:grid grid-cols-1 pt-32  mb-16 " >
                    <h3 class="text-4xl font-semibold">Projetos</h3>
                </div>
                <div class="md:max-w-screen-xl mx-auto mb-16 pl-8   border-l border-black">
                    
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
                        <p class="mb-3 font-semibold">Cofinanciado por:</p>
                        <img class="w-1/3" src="assets/imgs/financiamento.png" alt="">
                    </div>

                </div>
                
                <div class="md:max-w-screen-xl mx-auto mb-16 pl-8 border-l border-black">
                    <p class="mb-2 font-semibold text-lg"> Agenda: NGS - New Generation Storage</p>
                    <p class="mb-2"><span class="font-semibold">Líder do Consórcio:</span>  DST SOLAR,S.A</p>
                    <p class="mb-2"><span class="font-semibold">Descrição da Agenda:</span>  O Pacto de Inovação New Generation Storage (NGS) encontra-se completamente alinhado com a estratégia de transição energética da União Europeia até 2040, e o repto para a eletrificação completa da mobilidade até 2035. Tendo por base um modelo estruturado em 8 Work Packages que abarcam a totalidade da cadeia de valor de produção de componentes, packs e reciclagem de baterias, propõe-se a agregação de valor a cada etapa do processo, culminando num objetivo comum: a criação de um novo ecossistema tecnológico na área das baterias que se irá destacar a indústria nacional no mercado global. Através da cooperação de 47 entidades pretende-se transformar estruturalmente o tecido produtivo nacional, criando as condições necessárias-ao nível tecnológico e recursos humanos-para um ecossistema industrial capacitado para a produção em massa de tecnologias inovadoras, e uma cadeia - de - valor completa que permita a gestão de fim - de - vida de referência a nível mundial.</p>
                    <p class="mb-2"><span class="font-semibold">Data de início:</span>  01-01-2022</p>
                    <p class="mb-2"><span class="font-semibold">Data de Conclusão:</span>  31-12-2025</p>
                    <p class="mb-2"><span class="font-semibold">Investimento:</span>  194 801 930,98 €</p>

                    <p class="mb-2"><span class="font-semibold">Objetivos, atividades e resultados esperados/atingidos: </span> 
                    <!--O WP 3 “ Montagem de Baterias ” prevê a instalação de três linhas de montagem produtivas para módulos de baterias estacionárias para a indústria automotiva; prevê ainda a integração de cabeamento, conectores e invólucros, bem como sistemas de gerenciamento de energia e eletrônicos de controle, modelagem e desenvolvimento do produto proposto.
                    O WP 6 “Formação e Cursos Avançados” é transversal a todo o Pacto de Inovação NGS e tem o objetivo de capacitar recursos humanos nas empresas envolvidas no NGS, bem como fornecer formação altamente especializada para futuros estudantes de mestrado e doutorado, promovendo qualificações técnicas e universitárias nas empresas.</p>-->
                    “ Montagem de Baterias ” prevê a instalação de três linhas de montagem produtivas para módulos de baterias estacionárias para a indústria automotiva; prevê ainda a integração de cabeamento, conectores e invólucros, bem como sistemas de gerenciamento de energia e eletrônicos de controle, modelagem e desenvolvimento do produto proposto.
                    “Formação e Cursos Avançados” é transversal a todo o Pacto de Inovação NGS e tem o objetivo de capacitar recursos humanos nas empresas envolvidas no NGS, bem como fornecer formação altamente especializada para futuros estudantes de mestrado e doutorado, promovendo qualificações técnicas e universitárias nas empresas.
                    </p>

                    <p class="mb-2"><span class="font-semibold">Entidade beneficiária:</span>  EDMTECH, LDA</p>
                    <p class="mb-2"><span class="font-semibold">Investimento entidade beneficiária:</span>  8 291 740,00€</p>
                    <p class="mb-3 font-semibold">Cofinanciado por:</p>
                    <img class="w-1/3" src="assets/imgs/financiamento-02.png " alt="">
                </div>

                <div class="md:max-w-screen-xl mx-auto mb-16 pl-8 border-l border-black">
                    <p class="mb-2 font-semibold text-lg"> AM2R | Agenda Mobilizadora para a Inovação Empresarial no Setor das Duas Rodas</p>
                    <p class="mb-2"><span class="font-semibold">Líder do Consórcio:</span>  POLISPORT PLÁSTICOS</p>
                    <p class="mb-2"><span class="font-semibold">Descrição da Agenda:</span>  A AM2R é composta por entidades capazes de produzir internamente e autonomizar o setor com uma cadeia de abastecimento totalmente integrada na cadeia de valor, criando uma oferta mais competitiva no mercado global com veículos de duas rodas "100% made in Portugal".</p>
                    <p class="mb-2"><span class="font-semibold">Objetivo:</span>  Operacionalizar a intervenção em áreas prioritárias na cadeia de valor que permitirão transformar o perfil produtivo nacional e desenvolver um novo perfil de especialização no setor.</p>
                    <p class="mb-2"><span class="font-semibold">Investimento da Agenda:</span>  213 739 775,68€</p>                
                    <p class="mb-2"><span class="font-semibold">Entidade beneficiária:</span>  EDMTECH,Lda.</p>
                    <p class="mb-2"><span class="font-semibold">ABIMOTA:</span>  842 546,28€</p>
                    <p class="mb-3 font-semibold">Cofinanciado por:</p>
                    <img class="w-1/3" src="assets/imgs/financiamento-02.png " alt="">
                </div>

                <div class="md:max-w-screen-xl mx-auto mb-16 pl-8 border-l border-black">
                    <p class="mb-2 font-semibold text-lg"> Be.Neutral | Agenda de Mobilidade para a Neutralidade Carbónica nas Cidades</p>
                    <p class="mb-2"><span class="font-semibold">Líder do Consórcio:</span>  NOS COMUNICAÇÕES, S.A.</p>
                    <p class="mb-2"><span class="font-semibold">Descrição da Agenda:</span>  A Be.Neutral tem a ambição de posicionar Portugal como exportador de produtos ciber-físicos de mobilidade carbono zero para cidades de todo o mundo. Foi desenhada a partir da oportunidade de desenvolver, industrializar e operar novos produtos e serviços de mobilidade (dispositivos físicos, conetividade e plataformas de ciência de dados), com capacidade de quantificação em tempo real das emissões para acelerar a neutralidade carbónica até 2030.</p>
                    <!-- <p class="mb-2"><span class="font-semibold">Objetivo:</span>  </p> -->
                    <p class="mb-2"><span class="font-semibold">Investimento da Agenda:</span>  221 376 867,92€</p>                
                    <p class="mb-2"><span class="font-semibold">Entidade beneficiária:</span>  EDMTECH,Lda.</p>
                    <p class="mb-2"><span class="font-semibold">Investimento do beneficiário</span>  3 980 831,47€</p>
                    <p class="mb-3 font-semibold">Cofinanciado por:</p>
                    <img class="w-1/3" src="assets/imgs/financiamento-02.png " alt="">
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

