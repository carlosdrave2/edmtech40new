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
    
        <title>edmtech | Case Studies</title>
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
                include("menu-en.html")
            ?>    
    </div>
<!--END - MENU-->
        <main class="relative z-10 bg-white ">
<!--HEADER-->
            <header class="flex flex-row items-center bg-edm-blue2 image-header">
                <div class="md:max-w-screen-xl w-full mx-auto"> <!---->
                    <div class="md:px-24">
                        <h2 class="p-8  text-5xl text-white font-medium ">
                            <p>case studies</p></br>
                        </h2>
                    </div>    
                </div>
            </header>
            <!--END - HEADER-->
<!---PROJECT 1-->
            <section  id="p1">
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
                                    <img  src="assets/imgs/cs_p1_img_main.jpg" alt="">
                                    
                                </div>
                            </div>

                            <div >
                                <div class="flex flex-row md:flex-col ">
                                    <div><img  src="assets/imgs/logos_areas_labs_150px.png" alt="" class="py-p md:w-48   bg-edm-red pl-2 md:pr-12"></div>
                                    <div><img  src="assets/imgs/logos_areas_smartcities_150px.png" alt="" class="py-p md:w-48   bg-edm-blue2 pl-2 md:pr-12"></div>
                                    <div><img  src="assets/imgs/logos_areas_batteries_150px.png" alt="" class="py-p md:w-48   bg-edm-blue3 pl-2 md:pr-12"></div>
                                    <div><img src="assets/imgs/logos_areas_mobility_150px.png" alt="" class="py-p md:w-48   bg-edm-blue4 pl-2 md:pr-12"></div>
                                </div><!---COLUNA ÁREAS DO PROJECTO-->

                                <p class="text-edm-gray2 pl-2 py-p">focus areas</p>
                                
                            </div>

                            <div class="md:my-16 my-8 px-4 md:px-0"> 
                                <p>The development of Lisbon's bikesharing system in 2017 kickstarted a number of other bikesharing and mobility projects in different cities.   </p>  
                                <p class=" mt-4 text-edm-gray2">We have create our own bikesharing system, versatile enough to implement on any city. Today, its implementation is a part of everyday life of people in Lisbon, Santo Tirso, Águeda, Seia, Covilhã, Alenquer, Lousada, and it's currently being implemented in other cities.
                            </p>
                            </div>
                        </div>

                    </div>
                </div>


                <div class="md:max-w-screen-xl mx-auto md:flex justify-around text-center md:my-4 my-24" > 
                    <div class="mb-24">
                        <h1 class=" value font-light text-7xl text-edm-blue3 " akhi="4.2">0</h1>
                        <p class="text-lg">Millions of trips and counting</p>
                    </div> 
                    <div class="mb-24">
                        <h1 class="value font-light text-7xl text-edm-blue3 " akhi="200">0</h1>
                        <p class="text-lg">Stations and counting</p>
                    </div> 
                    <div>
                        <h1 class="value font-light text-7xl text-edm-blue3 " akhi="5000">0</h1>
                        <p class="text-lg">Average number of trips/day</p>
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
                        <h1 class=" font-bold text-3xl px-8 pb-8">technical info</h1>
                        <div class="px-8 ">
                            <div class="md:grid grid-cols-2  mb-8 items-start">
                                <div class="pl-2 border-l-2 border-edm-red  mb-8">
                                    <h2 class="font-bold text-xl mb-2">Project</h2>
                                    <p>EDMTECH Bikesharing System</p>
                                </div>
                                <div class="pl-2 border-l-2 border-edm-red">
                                    <h2 class=" font-bold text-xl mb-2">Focus Areas</h2>
                                    <p class="">edm . labs</br>edm . smartcities</br>edm . mobility</br>edm . batteries</p>
                                </div>
                            </div>
                            <h2 class="pl-2 border-l-2 border-edm-red font-bold text-xl mb-2">Briefing</h2>
                            <p class=" mb-2 pl-4 md:w-3/4">Our Bikesharing System needed to meet these needs</p>
                            <ul class="mb-8 pl-4">
                                <li> •  Electric/Conventional Bike: battery and GSM/GPS module;</li>
                                <li> •  Stations distributed throughout the city;</li>
                                <li> •  Docking system;</li>
                                <li> •  Comm management Server/Database/Backoffice;</li>
                                <li> •  Mobile device app;</li>
                                <li> •  RFID Renting Card System;</li>
                                <li> •  Battery Charge Management;</li>
                            </ul>
                                
                                </p>
                            <h2 class="pl-2 border-l-2 border-edm-red font-bold text-xl mb-2">Technologies</h2>
                            <p class=" mb-8  pl-4" >  

                                •  GPS</br>
                                •  GSM</br>
                                •  CAN Bus</br>
                                •  Lithium Batteries</br>
                                •  BMS
                            </p>
                            <h2 class="pl-2 border-l-2 border-edm-red font-bold text-xl mb-2">Final Implementation</h2>
                            <p class=" mb-8 pl-4  md:w-3/4">We developed and deployed a bikesharing system with batteries, GSM/GPS modules and custom BMS, online management platform with an app, with the capacity to manage thousands of trips, users and bikes per day.</p>
                        </div>
                    </div>
                </div>
            </section>

<!--PROJECT 2-->
            <section id="p2" >
                <div class="md:grid grid-cols-[30%_70%] "><!---DESCRIÇÃO PROJECTO-->
                    <div ><!---COLUNA DO P-->
                        <h1 class="bg-edm-red text-right text-neutral-100 p-4 md:text-6xl text-4xl md:h-20 h-16">P02</h1>
                        <div  class="flex flex-row justify-end " href="#" >
                            <img  class=" hidden md:flex h-fit mx-4 my-2 border-b-[16px] border-edm-red" src="assets/imgs/p_proj2.png"  alt="">
                        </div>
                    </div>

                    <div class=""><!---COLUNA DO PROJECTO-->
                        <h1 class="bg-black text-left text-neutral-100 p-4 text-2xl  md:h-20">Access Control System</h1>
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

                                <p class="text-edm-gray2 pl-2 py-p">focus areas</p>
                                
                            </div>

                            <div class="md:my-16 my-8 px-4 md:px-0"> 
                                <p>Developed for use in labs with extremely demanding requirement accesses, this system controls multistage door entrances.</p>  
                                <p class=" mt-4 text-edm-gray2">It allows, for example, to stop more than a door to be open at the same time. In case of implementation on sterilization antechambers, you can also define a time window for the locking mechanisms.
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
                        <h1 class=" font-bold text-3xl px-8 pb-8">technical info</h1>
                        <div class=" px-8 ">
                            <div class="md:grid grid-cols-2  mb-8 items-start">
                                <div class="pl-2 border-l-2 border-edm-red  mb-8">
                                    <h2 class="font-bold text-xl mb-2">Project</h2>
                                    <p>Access Control System</p>
                                </div>
                                <div class="pl-2 border-l-2 border-edm-red">
                                    <h2 class=" font-bold text-xl mb-2">Focus Areas</h2>
                                    <p class="">edm . labs</br>edm . industry</p>
                                </div>
                            </div>
                            <h2 class="pl-2 border-l-2 border-edm-red font-bold text-xl mb-2">Briefing</h2>
                            <p class=" mb-8 pl-4 md:w-3/4">The system should be able to be both versatile and secure, easy to clean, implement different types of of permissions and minimal use of cables. </p>
                            <h2 class="pl-2 border-l-2 border-edm-red font-bold text-xl mb-2">Technologies</h2>
                            <p class=" mb-8  pl-4" >Capacitive Sensor;</br>IR Sensor</p>
                            <h2 class="pl-2 border-l-2 border-edm-red font-bold text-xl mb-2">Final Implementation</h2>
                            <p class=" mb-8 pl-4  md:w-3/4">As a solution, not only the the interface but a new wiring system were implemented in order to communicate with a Central Unit. The CU catches the data from the different interface units and commands the locking mechanisms. There are different interface units (passive and active interface) with different demands and technologies (IR and capacitive).</p>
                        </div>
                    </div>
                </div>
            </section>

<!---PROJECT 3-->
            <section id="p3" >
                <div class="md:grid grid-cols-[30%_70%] "><!---DESCRIÇÃO PROJECTO-->
                    <div ><!---COLUNA DO P-->
                        <h1 class="bg-edm-red text-right text-neutral-100 p-4 md:text-6xl text-4xl md:h-20 h-16">P03</h1>
                        <div  class="flex flex-row justify-end " href="#" >
                            <img  class=" hidden md:flex h-fit mx-4 my-2 border-b-[16px] border-edm-red" src="assets/imgs/p_proj3.png"  alt="">
                        </div>
                    </div>

                    <div class=""><!---COLUNA DO PROJECTO-->
                        <h1 class="bg-black text-left text-neutral-100 p-4 text-2xl  md:h-20" >Temperature Control System</h1>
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

                                <p class="text-edm-gray2 pl-2 py-p">focus areas</p>
                                
                            </div>

                            <div class="md:my-16 my-8 px-4 md:px-0"> 
                                <p>This solution allows for the real-time monitorization of up to 24 temperature sensors during the moulding processes of wind turbine blades. </p>  
                                <p class=" mt-4 text-edm-gray2">Besides the high number of permitted probes, its is also possible to implement thermistor probes, thermocouple and RTD-PT100. All the information is sent and settings received via ModBus TCP.
                            </p>
                            </div>
                        </div>

                    </div>
                </div>
                <div class="md:max-w-screen-xl mx-auto md:flex justify-around text-center md:my-4 my-24" > 
                    <div class="mb-24 md:px-36 px-16">
                        <h1 class=" value font-light text-7xl text-edm-blue3 " akhi="60">0</h1>
                        <p class="text-lg">Siemens Gamesa Production Percentage</p>
                    </div> 
                    <div class="mb-24 md:px-36 px-16">
                        <h1 class="value font-light text-7xl text-edm-blue3 " akhi="24">0</h1>
                        <p class="text-lg">LM Production Percentage</p>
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
                        <h1 class=" font-bold text-3xl px-8 pb-8">technical info</h1>
                        <div class="px-8 ">
                            <div class="md:grid grid-cols-2  mb-8 items-start">
                                <div class="pl-2 border-l-2 border-edm-red  mb-8">
                                    <h2 class="font-bold text-xl mb-2">Project</h2>
                                    <p>Temperature Control System</p>
                                </div>
                                <div class="pl-2 border-l-2 border-edm-red">
                                    <h2 class=" font-bold text-xl mb-2">Focus Areas</h2>
                                    <p class="">edm . labs</br>edm . industry</p>
                                </div>
                            </div>
                            <h2 class="pl-2 border-l-2 border-edm-red font-bold text-xl mb-2">Briefing</h2>
                            <p class=" mb-8 pl-4 md:w-3/4">
                            This system would need to successfully gather and acquire the data coming from different types of temperature sensors. The size of wind turbine blades would mean small data collecting errors could create big problems on the moulding process.</p>                               
                            </p>
                            <h2 class="pl-2 border-l-2 border-edm-red font-bold text-xl mb-2">Technologies</h2>
                            <p class=" mb-8  pl-4" >  
                                •  Thermistor;</br>
                                •  PT100;</br>
                                •  Thermocouple;</br>
                                •  ModBus TCP.</br>
                            </p>
                            <h2 class="pl-2 border-l-2 border-edm-red font-bold text-xl mb-2">Final Implementation</h2>
                            <p class=" mb-8 pl-4  md:w-3/4">The need to monitor the molding process temperature at many different point simultaneously and in real time allowed for the creation of a system that uses different probes and can be successfully used in different projects.</p>
                        </div>
                    </div>
                </div>
            </section>

<!---PROJECT 4-->
            <section id="p4" >
                <div class="md:grid grid-cols-[30%_70%] "><!---DESCRIÇÃO PROJECTO-->
                    <div ><!---COLUNA DO P-->
                        <h1 class="bg-edm-red text-right text-neutral-100 p-4 md:text-6xl text-4xl md:h-20 h-16">P04</h1>
                        <div  class="flex flex-row justify-end " href="#" >
                            <img  class=" hidden md:flex h-fit mx-4 my-2 border-b-[16px] border-edm-red" src="assets/imgs/p_proj4.png"  alt="">
                        </div>
                    </div>

                    <div class=""><!---COLUNA DO PROJECTO-->
                        <h1 class="bg-black text-left text-neutral-100 p-4 text-2xl  md:h-20">Self-Service Laundry Management</h1>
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

                                <p class="text-edm-gray2 pl-2 py-p">focus areas</p>
                                
                            </div>

                            <div class="md:my-16 my-8 px-4 md:px-0"> 
                                <p>This system aims to fill a gap in the market. Managing the cleaning products in self-service laundry stores saves time and cuts costs. </p>  
                                <p class=" mt-4 text-edm-gray2">This solution allows control of up to 8 machines simultaneously, and it's compatible with most washing machine brands in the market.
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
                        <h1 class=" font-bold text-3xl px-8 pb-8">technical info</h1>
                        <div class="px-8 ">
                            <div class="md:grid grid-cols-2  mb-8 items-start">
                                <div class="pl-2 border-l-2 border-edm-red  mb-8">
                                    <h2 class="font-bold text-xl mb-2">Project</h2>
                                    <p>Self-Service Laundry Management</p>
                                </div>
                                <div class="pl-2 border-l-2 border-edm-red">
                                    <h2 class=" font-bold text-xl mb-2">Focus Areas</h2>
                                    <p class="">edm . labs</br>edm . industry</p>
                                </div>
                            </div>
                            <h2 class="pl-2 border-l-2 border-edm-red font-bold text-xl mb-2">Briefing</h2>
                            <p class=" mb-8 pl-4 md:w-3/4">
                            This system needed to allow for more customization and flexible management than other solutions on the market, and still be able to be used in different types of stores, with different machines.</p>                               
                            </p>
                            <h2 class="pl-2 border-l-2 border-edm-red font-bold text-xl mb-2">Tecnologias</h2>
                            <p class=" mb-8  pl-4" >  
                                •  RS485;</br>
                                •  Capacitive Sensor.
                            </p>
                            <h2 class="pl-2 border-l-2 border-edm-red font-bold text-xl mb-2">Final Implementation</h2>
                            <p class=" mb-8 pl-4  md:w-3/4">The system implemented a master-slave typology, with communication RS485. A slave per machine report to the master. A plumbing management algorithm then optimizes the system. </p>
                        </div>
                    </div>
                </div>
            </section>

<!---PROJECT 5-->
            <section id="p5" >
                <div class="md:grid grid-cols-[30%_70%] "><!---DESCRIÇÃO PROJECTO-->
                    <div ><!---COLUNA DO P-->
                        <h1 class="bg-edm-red text-right text-neutral-100 p-4 md:text-6xl text-4xl md:h-20 h-16">P05</h1>
                        <div  class="flex flex-row justify-end " href="#" >
                            <img  class=" hidden md:flex h-fit mx-4 my-2 border-b-[16px] border-edm-red" src="assets/imgs/p_proj5.png"  alt="">
                        </div>
                    </div>

                    <div class=""><!---COLUNA DO PROJECTO-->
                        <h1 class="bg-black text-left text-neutral-100 p-4 text-2xl md:h-20" >Emergency Battery for High Sea Farm Fishing</h1>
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

                                <p class="text-edm-gray2 pl-2 py-p">focus areas</p>
                                
                            </div>

                            <div class="md:my-16 my-8 px-4 md:px-0"> 
                                <p>Successful and healthy aquaculture projects need constant monitorization, but also face the obstacle of being setup dozens of miles away from the coast.</p>  
                                <p class=" mt-4 text-edm-gray2">The system is composed of two buoys: one keeps the fuel, the ration, the comm and management system, and the other is the cage for the fish. The ability to raise and lower the cage helps keeping the ideal temperature for the fish to grow. Our battery system successfully kept the system as autonomous as possible in remote location.</p>
                            </div>
                        </div>
                        <div class="md:max-w-screen-xl mx-auto md:flex justify-around text-center md:my-4 my-24" > 
                        </div>

                    </div>
                </div>
                <div class="md:max-w-screen-xl mx-auto md:flex justify-around text-center md:my-4 my-24" > 
                    <div class="mb-24 px-24">
                        <h1 class=" value font-light text-7xl text-edm-blue3 " akhi="7">0</h1>
                        <p class="text-lg">Days without fuel supply</p>
                    </div> 
                    <div class="mb-24 px-24">
                        <h1 class="value font-light text-7xl text-edm-blue3 " akhi="200">0</h1>
                        <p class="text-lg">Max charge amperage and continuous discharge</p>
                    </div> 
                    <div class="mb-24 px-24">
                        <h1 class="value font-light text-7xl text-edm-blue3 " akhi="530">0</h1>
                        <p class="text-lg">Overcurrent amperage</p>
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
                        <h1 class=" font-bold text-3xl px-8 pb-8">technical info</h1>
                        <div class="px-8 ">
                            <div class="md:grid grid-cols-2  mb-8 items-start">
                                <div class="pl-2 border-l-2 border-edm-red  mb-8">
                                    <h2 class="font-bold text-xl mb-2">Project</h2>
                                    <p>Emergency Battery for High Sea Farm Fishing</p>
                                </div>
                                <div class="pl-2 border-l-2 border-edm-red">
                                    <h2 class=" font-bold text-xl mb-2">Focus Areas</h2>
                                    <p class="">edm . labs</br>edm . industry</p>
                                </div>
                            </div>
                            <h2 class="pl-2 border-l-2 border-edm-red font-bold text-xl mb-2">Briefing</h2>
                            <p class=" mb-8 pl-4 md:w-3/4">
                            The distance from shore of the buoys (~35Km) is both vital in growing healthy salmon, but it also poses an expensive logistical problem. The use of a reliable, capable and autonomous battery system would be ideal in this project.</p>                               
                            </p>
                            <h2 class="pl-2 border-l-2 border-edm-red font-bold text-xl mb-2">Technologies</h2>
                            <p class=" mb-8  pl-4" >  
                                •  LiFePo4 50A cells;</br>
                                •  24V@2600A
                            </p>
                            <h2 class="pl-2 border-l-2 border-edm-red font-bold text-xl mb-2">Final Implementation</h2>
                            <p class=" mb-8 pl-4  md:w-3/4">The system is composed of two buoys: one keeps the fuel, the ration, the comm and management system, and the other is the cage for the fish. The ability to raise and lower the cage helps keeping the ideal temperature for the fish to grow. Our battery system successfully kept the system as autonomous as possible in remote location</p>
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
                            <a href="areas-en.php"><svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8  text-white " fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7l4-4m0 0l4 4m-4-4v18" />
                            </svg></a>
                        </div>
                        <h3 class="font-bold text-2xl text-center mt-8 text-black">
                            Focus Areas
                        </h3>
                        <p class="text-center mt-4">EDMTECH works in different but intersecting fronts, maximizing its know-how, partnerships and synergies created throughout the years.</p>
                    </div>
                    <div class="mx-auto mt-16">
                        <div class="bg-edm-blue3  h-24 w-24 flex rounded-full rotate-45 justify-center items-center text-center mx-auto width-min" x-intersect="$el.classList.add('fadeGrowRot-class')">
                            <a href="baterias-en.php"><svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8  text-white " fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7l4-4m0 0l4 4m-4-4v18" />
                            </svg></a>
                        </div>
                        <h3 class="font-bold text-2xl text-center mt-8 text-black">
                            Batteries
                        </h3>
                        <p class="text-center mt-4">Our experience in customized battery development and production allows us to create the perfect solution for you.</p>
                    </div>
                    <div class="mx-auto mt-16">
                        <div class="bg-edm-blue3  h-24 w-24 flex rounded-full rotate-45 justify-center items-center text-center mx-auto width-min" x-intersect="$el.classList.add('fadeGrowRot-class')">
                            <a href="contactos-en.php"><svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8  text-white " fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7l4-4m0 0l4 4m-4-4v18" />
                            </svg></a>
                        </div>
                        <h3 class="font-bold text-2xl text-center mt-8 text-black">
                            Contact us
                        </h3>
                        <p class="text-center mt-4">Send us a message, we promise to answer back as soon as we can. We might have the solution  for you.</p>
                    </div>                      
                </div>
            </section>
<!--END OUTROS-->


        </main>
    </div>
    
<!--FOOTER-->
    <?php
        include('footer-en.php')
    ?>

    <!--SCRIPTS-->
    <script src="scripts.js"></script> 
</body>
</html>

