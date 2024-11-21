<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <link href="output.css" rel="stylesheet">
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
        
        <title>edmtech | Casos de Estudo</title>
        <link rel="icon" type="image/x-icon" href="assets/imgs/favicon-07-1-32x32.png">
        <style>
            .image-header  {
                background-image: url(assets/imgs/case_studies_header.png);
                min-height: 80vh; 
                background-repeat: no-repeat;
                background-size: cover;
            }          
            @media screen and (max-width: 768px) {
                .image-header {
                    background-image: url(assets/imgs/case_studies_header_sm.png);
                }
            }
        </style>
    </head>
<body x-data="{navbarOpen: false, scrolledFromTop: false}"  @scroll.window="window.pageYOffset > 60 ? scrolledFromTop = true : scrolledFromTop = false" class="font-sora font-normal text-sm w-full text-edm-gray1"> <!--comentado @scroll.window="window.pageYOffset > 60 ? scrolledFromTop = true : scrolledFromTop = false"-->
    <div class="relative z-1 min-h-screen bg-white m-auto">   
<!--MENU-->
        <div class="fixed w-screen bg-black bg-opacity-0 z-50 transition duration-100" :class="{'bg-opacity-50': scrolledFromTop}" > <!--navigation full width   :class="{'h-24': !scrolledFromTop, 'h-12': scrolledFromTop}"-->       
        <?php
                include("menu.html")
            ?>    
    </div>
<!--END - MENU-->
        <main class="relative z-10 bg-white ">
<!--HEADER-->
            <header class="flex flex-row items-center bg-edm-blue2 image-header">
                <div class="md:max-w-screen-xl w-full mx-auto"> <!---->
                    <div class="md:px-24">
                        <h2 class="p-8  text-5xl text-white font-medium ">
                            <p>casos de estudo</p></br>
                        </h2>
                    </div>    
                </div>
            </header>
            <!--END - HEADER-->
<!---PROJECT 1-->
            <section id="p1">
                <div class="md:grid grid-cols-[30%_70%] "><!---DESCRIÇÃO PROJECTO-->
                    <div ><!---COLUNA DO P-->
                        <h1 class="bg-edm-red text-right text-neutral-100 p-4 md:text-6xl text-4xl md:h-20 h-16">P01</h1>
                        <div  class="flex flex-row justify-end " href="#" >
                            <img  class=" hidden md:flex h-fit mx-4 my-2 border-b-[16px] border-edm-red" src="assets/imgs/p_proj1.png"  alt="">
                        </div>
                    </div>

                    <div class=""><!---COLUNA DO PROJECTO-->
                        <h1 class="bg-black text-left text-neutral-100 p-4 text-2xl h-12 md:h-20" >Bikesharing EDMTECH</h1>
                        <div class="md:grid grid-cols-2">
                            <div ><!---COLUNA IMG-->
                                <div >
                                    <img  src="assets/imgs/cs_p1_img_main.webp" alt="">
                                    
                                </div>
                            </div>

                            <div >
                                <div class="flex flex-row md:flex-col ">
                                    <div><img  src="assets/imgs/logos_areas_labs_150px.png" alt="" class="py-p md:w-48   bg-edm-red pl-2 md:pr-12"></div>
                                    <div><img  src="assets/imgs/logos_areas_smartcities_150px.png" alt="" class="py-p md:w-48   bg-edm-blue2 pl-2 md:pr-12"></div>
                                    <div><img  src="assets/imgs/logos_areas_batteries_150px.png" alt="" class="py-p md:w-48   bg-edm-blue3 pl-2 md:pr-12"></div>
                                    <div><img src="assets/imgs/logos_areas_mobility_150px.png" alt="" class="py-p md:w-48   bg-edm-blue4 pl-2 md:pr-12"></div>
                                </div><!---COLUNA ÁREAS DO PROJECTO-->

                                <p class="text-edm-gray2 pl-2 py-p">áreas de atuação</p>
                                
                            </div>

                            <div class="md:my-16 my-8 px-4 md:px-0"> 
                                <p>A criação com sucesso de um sistema de bikesharing numa capital europeia como Lisboa em 2017 pela edmtech, criou a procura, por parte de outros municípios, de sistemas de bikesharing e de mobilidade urbana.</p>  
                                <p class=" mt-4 text-edm-gray2">A edmtech criou então um sistema de bikesharing próprio, versátil suficiente para implementação em qualquer cidade. Hoje, este sistema está implementado, além de Lisboa, em cidades como  Santo Tirso, Águeda, Seia, Covilhã, Alenquer, Lousada, e continua a crescer para outras.
                            </p>
                            </div>
                        </div>

                    </div>
                </div>
                <div class="md:max-w-screen-xl mx-auto md:flex justify-around text-center md:my-4 my-24" > 
                    <div class="mb-24">
                        <h1 class=" value font-light text-7xl text-edm-blue3 " akhi="4.2">0</h1>
                        <p class="text-lg">Milhões de viagens e a contar</p>
                    </div> 
                    <div class="mb-24">
                        <h1 class="value font-light text-7xl text-edm-blue3 " akhi="200">0</h1>
                        <p class="text-lg">Estações</p>
                    </div> 
                    <div>
                        <h1 class="value font-light text-7xl text-edm-blue3 " akhi="5000">0</h1>
                        <p class="text-lg">Média de viagens/dia</p>
                    </div> 
                </div>
                <div class="bg-edm-blue1 ">
                    <div class="md:max-w-screen-xl md:mx-auto grid md:grid-cols-2 " >
                        <div><img src="assets/imgs/bike_02-03.webp" alt=""></div>
                        <div class=" flex w-1/2"><img src="assets/imgs/bike_04.jpg" alt="">
                        <img src="assets/imgs/CS_bikes_bateria-1.webp" alt=""></div>
                    </div>
                </div>

                <div class="bg-edm-blue2 ">
                    <div class="md:max-w-screen-xl md:mx-auto md:grid grid-cols-[34%_66%] py-24  text-neutral-100  " >
                        <h1 class=" font-bold text-3xl px-8 pb-8">ficha técnica</h1>
                        <div class="px-8 ">
                            <div class="md:grid grid-cols-2  mb-8 items-start">
                                <div class="pl-2 border-l-2 border-edm-red  mb-8">
                                    <h2 class="font-bold text-xl mb-2">Projecto</h2>
                                    <p>Sistema Bikesharing EDMTECH</p>
                                </div>
                                <div class="pl-2 border-l-2 border-edm-red">
                                    <h2 class=" font-bold text-xl mb-2">Áreas de Atuação</h2>
                                    <p class="">edm . labs</br>edm . smartcities</br>edm . mobility</br>edm . batteries</p>
                                </div>
                            </div>
                            <h2 class="pl-2 border-l-2 border-edm-red font-bold text-xl mb-2">Briefing</h2>
                            <p class=" mb-2 pl-4 md:w-3/4">
                                O sistema EDMTECH necessitaria responder às seguintes necessidades:</p>
                            <ul class="mb-8 pl-4">
                                <li> •  Bicicleta elétrica/convencional: bateria e módulo GSM/GPS;</li>
                                <li> •  Sistema com estações distribuídas pela cidade;</li>
                                <li> •  Tracamentco com docas;</li>
                                <li> •  Gestão de comunicações Servidor/base de dados/BackOffice;</li>
                                <li> •  Aplicação para dispositivos móveis;</li>
                                <li> •  Sistema de Aluguer por cartão RFID;</li>
                                <li> •  Gestão de Carregamento de Baterias;</li>
                            </ul>
                                
                                </p>
                            <h2 class="pl-2 border-l-2 border-edm-red font-bold text-xl mb-2">Tecnologias</h2>
                            <p class=" mb-8  pl-4" >  

                                •  GPS</br>
                                •  GSM</br>
                                •  CAN Bus</br>
                                •  Baterias de Lítio</br>
                                •  BMS
                            </p>
                            <h2 class="pl-2 border-l-2 border-edm-red font-bold text-xl mb-2">Solução Implementada</h2>
                            <p class=" mb-8 pl-4  md:w-3/4">A EDMTECH criou um sistema que inclui bicicletas com bateria e módulo GSM/GPS e gestão de carregamento costumizado, plataforma online, aplicação para telemóveis, gestão online com backoffice que consegue gerir milhares de utilizadores, bicicletas e viagens por dia.</p>
                        </div>
                    </div>
                </div>
            </section>

<!--PROJECT 2-->
            <section id="p2">
                <div class="md:grid grid-cols-[30%_70%] "><!---DESCRIÇÃO PROJECTO-->
                    <div ><!---COLUNA DO P-->
                        <h1 class="bg-edm-red text-right text-neutral-100 p-4 md:text-6xl text-4xl md:h-20 h-16">P02</h1>
                        <div  class="flex flex-row justify-end " href="#" >
                            <img  class=" hidden md:flex h-fit mx-4 my-2 border-b-[16px] border-edm-red" src="assets/imgs/p_proj2.png"  alt="">
                        </div>
                    </div>

                    <div class=""><!---COLUNA DO PROJECTO-->
                        <h1 class="bg-black text-left text-neutral-100 p-4 text-2xl  md:h-20">Sistema de Gestão de Acessos</h1>
                        <div class="md:grid grid-cols-2">
                            <div ><!---COLUNA IMG-->
                                <div >
                                    <img  src="assets/imgs/cs_p2_img_main.webp" alt="">
                                    
                                </div>
                            </div>

                            <div >
                                <div class="flex flex-row md:flex-col ">
                                    <div><img  src="assets/imgs/logos_areas_labs_150px.png" alt="" class="py-p md:w-48   bg-edm-red pl-2 md:pr-12"></div>
                                    <div><img  src="assets/imgs/logos_areas_industry_150px.png " alt="" class="py-p md:w-48   bg-edm-orange pl-2 md:pr-12"></div>
                                </div><!---COLUNA ÁREAS DO PROJECTO-->

                                <p class="text-edm-gray2 pl-2 py-p">áreas de atuação</p>
                                
                            </div>

                            <div class="md:my-16 my-8 px-4 md:px-0"> 
                                <p>A criação com sucesso de um sistema de bikesharing numa capital europeia como Lisboa em 2017 pela edmtech, criou a procura, por parte de outros municípios, de sistemas de bikesharing e de mobilidade urbana.</p>  
                                <p class=" mt-4 text-edm-gray2">A edmtech criou então um sistema de bikesharing próprio, versátil suficiente para implementação em qualquer cidade. Hoje, este sistema está implementado, além de Lisboa, em cidades como  Santo Tirso, Águeda, Seia, Covilhã, Alenquer, Lousada, e continua a crescer para outras.
                            </p>
                            </div>
                        </div>

                    </div>
                </div>

                <div class="bg-edm-blue1 ">
                    <div class="md:max-w-screen-xl md:mx-auto grid md:grid-cols-2 " >
                        <div><img src="assets/imgs/cs_p2_c1_door_ani.gif" alt=""></div>
                        <div class=" flex w-1/2"><img src="assets/imgs/cs_p2_1c_PCB.webp" alt="">
                        <img src="assets/imgs/cs_p2_3c_door.jpg" alt=""></div>
                    </div>
                </div>

                <div class="bg-edm-blue2 ">
                    <div class="md:max-w-screen-xl md:mx-auto md:grid grid-cols-[34%_66%] py-24  text-neutral-100  " >
                        <h1 class=" font-bold text-3xl px-8 pb-8">ficha técnica</h1>
                        <div class=" px-8 ">
                            <div class="md:grid grid-cols-2  mb-8 items-start">
                                <div class="pl-2 border-l-2 border-edm-red  mb-8">
                                    <h2 class="font-bold text-xl mb-2">Projecto</h2>
                                    <p>Sistema de Gestão de Acessos</p>
                                </div>
                                <div class="pl-2 border-l-2 border-edm-red">
                                    <h2 class=" font-bold text-xl mb-2">Áreas de Atuação</h2>
                                    <p class="">edm . labs</br>edm . industry</p>
                                </div>
                            </div>
                            <h2 class="pl-2 border-l-2 border-edm-red font-bold text-xl mb-2">Briefing</h2>
                            <p class=" mb-8 pl-4 md:w-3/4">O sistema desenvolvido necessitaria que a gestão de entradas fosse versátil e segura, fácil de limpar, com diferentes tipos de permissão e com o mínimo de cabelagens. </p>
                            <h2 class="pl-2 border-l-2 border-edm-red font-bold text-xl mb-2">Tecnologias</h2>
                            <p class=" mb-8  pl-4" >Sensor Capacitivo;</br>Sensor infravermelho</p>
                            <h2 class="pl-2 border-l-2 border-edm-red font-bold text-xl mb-2">Solução Implementada</h2>
                            <p class=" mb-8 pl-4  md:w-3/4">Como solução para este projecto, criou-se não só as placas de interface, como também a cablagem costumizada de ligação à unidade de gestão central. Esta unidade central recebe informações das placas de interface e envia as respetivas ordens de operação. Existem vários modelos de interface, sejam apenas de indicação (semáforos) ou que permitam o pedido de abertura de porta por meio de sensores (capacitivo ou infravermelho).</p>
                        </div>
                    </div>
                </div>
            </section>

<!---PROJECT 3-->
            <section id="p3">
                <div class="md:grid grid-cols-[30%_70%] "><!---DESCRIÇÃO PROJECTO-->
                    <div ><!---COLUNA DO P-->
                        <h1 class="bg-edm-red text-right text-neutral-100 p-4 md:text-6xl text-4xl md:h-20 h-16">P03</h1>
                        <div  class="flex flex-row justify-end " href="#" >
                            <img  class=" hidden md:flex h-fit mx-4 my-2 border-b-[16px] border-edm-red" src="assets/imgs/p_proj3.png"  alt="">
                        </div>
                    </div>

                    <div class=""><!---COLUNA DO PROJECTO-->
                        <h1 class="bg-black text-left text-neutral-100 p-4 text-2xl  md:h-20" >Sistema de Aquisição de Temperatura</h1>
                        <div class="md:grid grid-cols-2">
                            <div ><!---COLUNA IMG-->
                                <div >
                                    <img  src="assets/imgs/cs_p3_img_main.jpg" alt="">
                                    
                                </div>
                            </div>

                            <div >
                                <div class="flex flex-row md:flex-col ">
                                    <div><img  src="assets/imgs/logos_areas_labs_150px.png" alt="" class="py-p md:w-48   bg-edm-red pl-2 md:pr-12"></div>
                                    <div><img  src="assets/imgs/logos_areas_industry_150px.png" alt="" class="py-p md:w-48   bg-edm-orange pl-2 md:pr-12"></div>

                                </div><!---COLUNA ÁREAS DO PROJECTO-->

                                <p class="text-edm-gray2 pl-2 py-p">áreas de atuação</p>
                                
                            </div>

                            <div class="md:my-16 my-8 px-4 md:px-0"> 
                                <p>Este sistema permite a monitorização em tempo real da temperatura de até 24 sondas. Entre as suas múltiplas utilizações, foi utilizado na gestão da temperatura da construção das pás de eólicas. </p>  
                                <p class=" mt-4 text-edm-gray2">Além do elevado número de sondas permitidas, é também possível alterar, e ter em funcionamento simultâneamente sondas do tipo termístor, termopar e RTD-PT100. Toda a informação enviada e configurações recebidas são efectuadas via ModBus TCP.
                            </p>
                            </div>
                        </div>

                    </div>
                </div>
                <div class="md:max-w-screen-xl mx-auto md:flex justify-around text-center md:my-4 my-24" > 
                    <div class="mb-24 md:px-36 px-16">
                        <h1 class=" value font-light text-7xl text-edm-blue3 " akhi="60">0</h1>
                        <p class="text-lg">Percentagem da produção da Siemens Gamesa</p>
                    </div> 
                    <div class="mb-24 md:px-36 px-16">
                        <h1 class="value font-light text-7xl text-edm-blue3 " akhi="24">0</h1>
                        <p class="text-lg">Percentagem de toda a produção da LM</p>
                    </div> 

                </div>
                <div class="bg-edm-blue1 ">
                    <div class="md:max-w-screen-xl md:mx-auto grid md:grid-cols-2 " >
                        <div><img src="assets/imgs/cs_p3_c1_wing_ani.gif" alt=""></div>
                        <div><img src="assets/imgs/cs_p3_2c_PCB.jpg" alt=""></div>
                    </div>
                </div>

                <div class="bg-edm-blue2 ">
                    <div class="md:max-w-screen-xl md:mx-auto md:grid grid-cols-[34%_66%] py-24  text-neutral-100  " >
                        <h1 class=" font-bold text-3xl px-8 pb-8">ficha técnica</h1>
                        <div class="px-8 ">
                            <div class="md:grid grid-cols-2  mb-8 items-start">
                                <div class="pl-2 border-l-2 border-edm-red  mb-8">
                                    <h2 class="font-bold text-xl mb-2">Projecto</h2>
                                    <p>Sistema de Aquisição de Temperatura</p>
                                </div>
                                <div class="pl-2 border-l-2 border-edm-red">
                                    <h2 class=" font-bold text-xl mb-2">Áreas de Atuação</h2>
                                    <p class="">edm . labs</br>edm . industry</p>
                                </div>
                            </div>
                            <h2 class="pl-2 border-l-2 border-edm-red font-bold text-xl mb-2">Briefing</h2>
                            <p class=" mb-8 pl-4 md:w-3/4">
                                Este sistema permite colmatar a necessidade de um sistema da aquisição e aglomeração de dados provenientes de diversos tipos de sensores de temperatura.</p>                               
                            </p>
                            <h2 class="pl-2 border-l-2 border-edm-red font-bold text-xl mb-2">Tecnologias</h2>
                            <p class=" mb-8  pl-4" >  
                                •  Termístor;</br>
                                •  PT100;</br>
                                •  Termopar;</br>
                                •  ModBus TCP.</br>
                            </p>
                            <h2 class="pl-2 border-l-2 border-edm-red font-bold text-xl mb-2">Solução Implementada</h2>
                            <p class=" mb-8 pl-4  md:w-3/4">A necessidade da monitorização da temperatura em diversos locais simultâneamente e em tempo real  levou ao desenvolvimento de um sistema que permite, além disso, a utilização de diferentes sondas mediante os requisitos das gamas de temperatura do projeto, versátil o suficiente para ser utilizado em diferentes projectos</p>
                        </div>
                    </div>
                </div>
            </section>

<!---PROJECT 4-->
            <section id="p4">
                <div class="md:grid grid-cols-[30%_70%] "><!---DESCRIÇÃO PROJECTO-->
                    <div ><!---COLUNA DO P-->
                        <h1 class="bg-edm-red text-right text-neutral-100 p-4 md:text-6xl text-4xl md:h-20 h-16">P04</h1>
                        <div  class="flex flex-row justify-end " href="#" >
                            <img  class=" hidden md:flex h-fit mx-4 my-2 border-b-[16px] border-edm-red" src="assets/imgs/p_proj4.png"  alt="">
                        </div>
                    </div>

                    <div class=""><!---COLUNA DO PROJECTO-->
                        <h1 class="bg-black text-left text-neutral-100 p-4 text-2xl  md:h-20" >Sistema de Controlo de Lavandarias</h1>
                        <div class="md:grid grid-cols-2">
                            <div ><!---COLUNA IMG-->
                                <div >
                                    <img  src="assets/imgs/cs_p4_img_main.webp" alt="">
                                    
                                </div>
                            </div>

                            <div >
                                <div class="flex flex-row md:flex-col ">
                                    <div><img  src="assets/imgs/logos_areas_labs_150px.png" alt="" class="py-p md:w-48   bg-edm-red pl-2 md:pr-12"></div>
                                    <div><img  src="assets/imgs/logos_areas_industry_150px.png" alt="" class="py-p md:w-48   bg-edm-orange pl-2 md:pr-12"></div>

                                </div><!---COLUNA ÁREAS DO PROJECTO-->

                                <p class="text-edm-gray2 pl-2 py-p">áreas de atuação</p>
                                
                            </div>

                            <div class="md:my-16 my-8 px-4 md:px-0"> 
                                <p>A falta de opções de mercado dada a especificidade do produto aliada ao crescimento das lavandarias self-service, potenciou a procura de sistemas de controlo e gestão de lavandarias por parte dos fornecedores de produtos químicos. </p>  
                                <p class=" mt-4 text-edm-gray2">O sistema permite o controlo de até 8 máquinas de lavar em simultâneo sendo compativel com a grande maioria das máquinas de lavar existentes no mercado.
                            </p>
                            </div>
                        </div>

                    </div>
                </div>

                <div class="bg-edm-blue1 ">
                    <div class="md:max-w-screen-lg md:mx-auto flex justify-center " >
                        <div><img class="max-h-72" src="assets/imgs/cs_p4_1c_PCB.jpg" alt=""></div>
                        <div><img class="max-h-72" src="assets/imgs/cs_p4_2c_PCB.jpg" alt=""></div>
                    </div>
                </div>

                <div class="bg-edm-blue2 ">
                    <div class="md:max-w-screen-xl md:mx-auto md:grid grid-cols-[34%_66%] py-24  text-neutral-100  " >
                        <h1 class=" font-bold text-3xl px-8 pb-8">ficha técnica</h1>
                        <div class="px-8 ">
                            <div class="md:grid grid-cols-2  mb-8 items-start">
                                <div class="pl-2 border-l-2 border-edm-red  mb-8">
                                    <h2 class="font-bold text-xl mb-2">Projecto</h2>
                                    <p>Sistema de Controlo de Lavandarias</p>
                                </div>
                                <div class="pl-2 border-l-2 border-edm-red">
                                    <h2 class=" font-bold text-xl mb-2">Áreas de Atuação</h2>
                                    <p class="">edm . labs</br>edm . industry</p>
                                </div>
                            </div>
                            <h2 class="pl-2 border-l-2 border-edm-red font-bold text-xl mb-2">Briefing</h2>
                            <p class=" mb-8 pl-4 md:w-3/4">
                                A necessidade de um sistema de controlo e gestão de lavandarias customizado que fornecesse maior versatilidade ao cliente nas diversas configurações para cada tipo de lavandaria, seja self-service ou “privada”.</p>                               
                            </p>
                            <h2 class="pl-2 border-l-2 border-edm-red font-bold text-xl mb-2">Tecnologias</h2>
                            <p class=" mb-8  pl-4" >  
                                •  RS485;</br>
                                •  Sensor Capacitivo.
                            </p>
                            <h2 class="pl-2 border-l-2 border-edm-red font-bold text-xl mb-2">Solução Implementada</h2>
                            <p class=" mb-8 pl-4  md:w-3/4">Criou-se um sistema de topologia master-slave, com comunicação RS485. Um slave por cada máquina que reporta à unidade central. Algoritmo de gestão da canalização inteligente, criado de forma a otimizar o funcionamento do sistema. </p>
                        </div>
                    </div>
                </div>
            </section>

<!---PROJECT 5-->
            <section id="p5">
                <div class="md:grid grid-cols-[30%_70%] "><!---DESCRIÇÃO PROJECTO-->
                    <div ><!---COLUNA DO P-->
                        <h1 class="bg-edm-red text-right text-neutral-100 p-4 md:text-6xl text-4xl md:h-20 h-16">P05</h1>
                        <div  class="flex flex-row justify-end " href="#" >
                            <img  class=" hidden md:flex h-fit mx-4 my-2 border-b-[16px] border-edm-red" src="assets/imgs/p_proj5.png"  alt="">
                        </div>
                    </div>

                    <div class=""><!---COLUNA DO PROJECTO-->
                        <h1 class="bg-black text-left text-neutral-100 p-4 text-2xl md:h-20" >Bateria de Emergência para High Sea Farm Fishing</h1>
                        <div class="md:grid grid-cols-2">
                            <div ><!---COLUNA IMG-->
                                <div >
                                    <img  src="assets/imgs/cs_p5_img_main.webp" alt="">
                                    
                                </div>
                            </div>

                            <div >
                                <div class="flex flex-row md:flex-col ">
                                    <div><img  src="assets/imgs/logos_areas_labs_150px.png" alt="" class="py-p md:w-48   bg-edm-red pl-2 md:pr-12"></div>
                                    <div><img  src="assets/imgs/logos_areas_industry_150px.png" alt="" class="py-p md:w-48   bg-edm-orange pl-2 md:pr-12"></div>
                                    <div><img  src="assets/imgs/logos_areas_batteries_150px.png" alt="" class="py-p md:w-48   bg-edm-blue3 pl-2 md:pr-12"></div>

                                </div><!---COLUNA ÁREAS DO PROJECTO-->

                                <p class="text-edm-gray2 pl-2 py-p">áreas de atuação</p>
                                
                            </div>

                            <div class="md:my-16 my-8 px-4 md:px-0"> 
                                <p>A produção em cativeiro de determinadas espécies de peixes em habitat selvagem controlado é dependente de autonomia energética fiável e robusta em alto mar.</p>  
                                <p class=" mt-4 text-edm-gray2">O sistema instalado é constituído por dois elementos uma bóia onde guarda combustível, ração de crescimento e sistema de  comunicação e gestão, e a jaula submersa onde são alimentados os peixes. A possibilidade de subir e descer a jaula controla a
                                    temperatura ideal em cada fase de crescimento.</p>
                            </div>
                        </div>
                        <div class="md:max-w-screen-xl mx-auto md:flex justify-around text-center md:my-4 my-24" > 
                        </div>

                    </div>
                </div>
                <div class="md:max-w-screen-xl mx-auto md:flex justify-around text-center md:my-4 my-24" > 
                    <div class="mb-24 px-24">
                        <h1 class=" value font-light text-7xl text-edm-blue3 " akhi="7">0</h1>
                        <p class="text-lg">Dias sem abastecimento de combustível</p>
                    </div> 
                    <div class="mb-24 px-24">
                        <h1 class="value font-light text-7xl text-edm-blue3 " akhi="200">0</h1>
                        <p class="text-lg">Amperagem da cárga máxima e descarga contínua</p>
                    </div> 
                    <div class="mb-24 px-24">
                        <h1 class="value font-light text-7xl text-edm-blue3 " akhi="530">0</h1>
                        <p class="text-lg">Amperagem Overcurrent</p>
                    </div> 
                </div>
                <div class="bg-edm-blue1 ">
                    <div class="md:max-w-screen-xl md:mx-auto grid md:grid-cols-2 h-{100}" >
                        <div class=" flex w-1/2"><img src="assets/imgs/cs_p5_1c_battery.jpg" alt="">
                        <img src="assets/imgs/cs_p5_2c_buoy.jpg" alt=""></div><div class=" flex w-1/2"><img class="" src="assets/imgs/cs_p5_3c_battery.jpg" alt=""></div>
                    </div>
                </div>

                <div class="bg-edm-blue2 ">
                    <div class="md:max-w-screen-xl md:mx-auto md:grid grid-cols-[34%_66%] py-24  text-neutral-100  " >
                        <h1 class=" font-bold text-3xl px-8 pb-8">ficha técnica</h1>
                        <div class="px-8 ">
                            <div class="md:grid grid-cols-2  mb-8 items-start">
                                <div class="pl-2 border-l-2 border-edm-red  mb-8">
                                    <h2 class="font-bold text-xl mb-2">Projecto</h2>
                                    <p>Bateria de Emergência para High Sea Farm Fishing</p>
                                </div>
                                <div class="pl-2 border-l-2 border-edm-red">
                                    <h2 class=" font-bold text-xl mb-2">Áreas de Atuação</h2>
                                    <p class="">edm . labs</br>edm . industry</p>
                                </div>
                            </div>
                            <h2 class="pl-2 border-l-2 border-edm-red font-bold text-xl mb-2">Briefing</h2>
                            <p class=" mb-8 pl-4 md:w-3/4">
                                O afastamento das bóias da costa, a 35km (vital no crescimento da espécie) torna muito despendiosas as viagens ao local, e a necessidade de um sistema autónomo era essencial.</p>                               
                            </p>
                            <h2 class="pl-2 border-l-2 border-edm-red font-bold text-xl mb-2">Tecnologias</h2>
                            <p class=" mb-8  pl-4" >  
                                •  Células LiFePo4 50A;</br>
                                •  24V@2600A
                            </p>
                            <h2 class="pl-2 border-l-2 border-edm-red font-bold text-xl mb-2">Solução Implementada</h2>
                            <p class=" mb-8 pl-4  md:w-3/4">O sistema instalado é constituído por dois elementos uma bóia onde guarda combustível, ração de crescimento e sistema de  comunicação e gestão, e a jaula submersa onde são alimentados os peixes. A possibilidade de subir e descer a jaula controla a
                                temperatura ideal em cada fase de crescimento.</p>
                        </div>
                    </div>
                </div>
            </section>
<!--END-PROJECTOS-->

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

    <!--SCRIPTS-->
    <script src="scripts.js"></script> 
</body>
</html>

