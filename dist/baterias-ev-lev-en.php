<?php
    include('submit-batteries.php')
?>

<!DOCTYPE html>
<html lang="en">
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
                include("menu-en.html")
            ?>
        </div>
<!--END - MENU-->
        <main class="relative z-10 bg-white ">
<!--HEADER-->
            <header class="object-left-top object-contain bg-no-repeat bg-[url('assets/imgs/batteries-header-12.png')] h-[48rem]" >
                <div class=" grid md:grid-cols-2 max-w-screen-xl mx-auto content-end h-full" >
                    <div></div>
                    <div class="pl-12">
                        <h1 class=" text-black  text-6xl font-bold">Electric Vehicles <span class="text-edm-blue4">&</span></br>Light Mobility</h1>
                        <ul class="mt-8">
                            <li class="my-4">
                                <a href="">
                                    <div class=" flex flex-row items-center">
                                       <svg version="1.1" id="Layer_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px"
                                        viewBox="0 0 40 40" style="enable-background:new 0 0 40 40;" xml:space="preserve" class="h-6 w-6 stroke-edm-blue3  stroke-2	mr-2">
                                        <style type="text/css">
                                            .st0{fill:none;stroke-miterlimit:10; }
                                        </style>
                                        <polyline class="st0 " points="36.9,2.9 36.9,36.9 2.9,36.9 "/>
                                        <line class="st0 " x1="2.9" y1="2.9" x2="36.9" y2="36.9"/>
                                        </svg>
                                        <p class="text-2xl">Cell Selection</p>      
                                    </div>                                                              
                                </a>
                            </li>
                            <li class="my-4">
                                <a href="">
                                    <div class=" flex flex-row items-center">
                                       <svg version="1.1" id="Layer_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px"
                                        viewBox="0 0 40 40" style="enable-background:new 0 0 40 40;" xml:space="preserve" class="h-6 w-6 stroke-edm-blue3  stroke-2	mr-2">
                                        <style type="text/css">
                                            .st0{fill:none;stroke-miterlimit:10; }
                                        </style>
                                        <polyline class="st0 " points="36.9,2.9 36.9,36.9 2.9,36.9 "/>
                                        <line class="st0 " x1="2.9" y1="2.9" x2="36.9" y2="36.9"/>
                                        </svg>
                                        <p class="text-2xl">BMS</p>      
                                    </div>                                                              
                                </a>
                            </li>
                            <li class="my-4">
                                <a href="">
                                    <div class=" flex flex-row items-center">
                                       <svg version="1.1" id="Layer_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px"
                                        viewBox="0 0 40 40" style="enable-background:new 0 0 40 40;" xml:space="preserve" class="h-6 w-6 stroke-edm-blue3  stroke-2	mr-2">
                                        <style type="text/css">
                                            .st0{fill:none;stroke-miterlimit:10; }
                                        </style>
                                        <polyline class="st0 " points="36.9,2.9 36.9,36.9 2.9,36.9 "/>
                                        <line class="st0 " x1="2.9" y1="2.9" x2="36.9" y2="36.9"/>
                                        </svg>
                                        <p class="text-2xl">Casing</p>      
                                    </div>                                                              
                                </a>
                            </li>
                            <li class="my-4">
                                <a href="">
                                    <div class=" flex flex-row items-center">
                                       <svg version="1.1" id="Layer_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px"
                                        viewBox="0 0 40 40" style="enable-background:new 0 0 40 40;" xml:space="preserve" class="h-6 w-6 stroke-edm-blue3  stroke-2	mr-2">
                                        <style type="text/css">
                                            .st0{fill:none;stroke-miterlimit:10; }
                                        </style>
                                        <polyline class="st0 " points="36.9,2.9 36.9,36.9 2.9,36.9 "/>
                                        <line class="st0 " x1="2.9" y1="2.9" x2="36.9" y2="36.9"/>
                                        </svg>
                                        <p class="text-2xl">Battery OEM Production</p>      
                                    </div>                                                              
                                </a>
                            </li>
                            <li class="my-4">
                                <a href="">
                                    <div class=" flex flex-row items-center">
                                       <svg version="1.1" id="Layer_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px"
                                        viewBox="0 0 40 40" style="enable-background:new 0 0 40 40;" xml:space="preserve" class="h-6 w-6 stroke-edm-blue3  stroke-2	mr-2">
                                        <style type="text/css">
                                            .st0{fill:none;stroke-miterlimit:10; }
                                        </style>
                                        <polyline class="st0 " points="36.9,2.9 36.9,36.9 2.9,36.9 "/>
                                        <line class="st0 " x1="2.9" y1="2.9" x2="36.9" y2="36.9"/>
                                        </svg>
                                        <p class="text-2xl">Cable Routing</p>      
                                    </div>                                                              
                                </a>
                            </li>
                            <li class="my-4">
                                <a href="">
                                    <div class=" flex flex-row items-center">
                                       <svg version="1.1" id="Layer_1" xmlns="http://www.w3.org/2000/svg" xmlns:xlink="http://www.w3.org/1999/xlink" x="0px" y="0px"
                                        viewBox="0 0 40 40" style="enable-background:new 0 0 40 40;" xml:space="preserve" class="h-6 w-6 stroke-edm-blue3  stroke-2	mr-2">
                                        <style type="text/css">
                                            .st0{fill:none;stroke-miterlimit:10; }
                                        </style>
                                        <polyline class="st0 " points="36.9,2.9 36.9,36.9 2.9,36.9 "/>
                                        <line class="st0 " x1="2.9" y1="2.9" x2="36.9" y2="36.9"/>
                                        </svg>
                                        <p class="text-2xl">Development<span class="text-gray-400 "> & </span>Production</p>      
                                    </div>                                                              
                                </a>
                            </li>
                        </ul>                                                                                                
                    </div>
                </div>        
            </header>
            
<!--END - HEADER-->


<!---Cell Selection-->
            <section class="mt-16 px-12">
                <div class="relative lg:grid grid-cols-2 max-w-screen-xl gap-12 mx-auto lg:items-center " >
                    <div class=" md:pl-24  py-8 sm:py-0 text-base">
                        <div class="text-7xl font-thin md:-ml-16 text-black -mt-12 my-4 tracking-tight">cell selection_</div>
                        <p>A <span class="underline-6 font-semibold">prismatic cell</span> is a cell whose chemistry is enclosed in a rigid casing. Its rectangular shape allows efficiently stacking multiple units in a battery module. There are two types of prismatic cells: the electrode sheets inside the casing (anode, separator, cathode) are either stacked or rolled and flattened. </p>
                        <p>Stacked prismatic cells can release more energy at once, offering better performance, whereas flattened prismatic cells contain more energy, offering more durability.</p>
                    </div>
                    <img class="z-20 sm:scale-75 lg:-translate-x-6" src="assets/imgs/battery-1.jpg" alt="" x-intersect="$el.classList.add('fadeInRtL-class')"><!---mt-24 -->
                </div>
                <div class="relative lg:grid grid-cols-2 max-w-screen-xl  gap-12 mx-auto xl:-mt-36  lg:items-center" >
                    <div class=" md:pl-24 py-8 sm:py-0 text-base">
                        <p><span class="underline-6 font-semibold">Cylindrical cells</span>  have more power than prismatic cells but they may store less energy.  While cylindrical cells might be taken over by prismatic cells, they are still very popular among many applications and high performance EVs.</p>
                    </div>
                    <img class="z-10 sm:scale-75 lg:translate-x-6"  src="assets/imgs/bat_02.jpg" alt="" x-intersect="$el.classList.add('fadeInRtL-class')" > <!--scale-75 - -mt-24-->
                </div>             
            </section>

<!---BMS-->   

            <section class=" -mt-20 px-12 sm:px-0 bg-edm-blue3 pt-36 pb-12 ">
                <div class="relative md:grid grid-cols-2 md:max-w-screen-xl mx-auto lg:items-center justify-items-stretch" >
                    <div class=" md:pl-24  py-8 sm:py-0 text-base text-white">
                        <div class="text-7xl font-thin md:-ml-16 -mt-12 my-4 tracking-tight">bms_</div>
                        <p class="text-2xl mb-2 text-gray-200">Battery Management System</p>
                        <p class="text-gray-200">The battery management system (BMS) is the “brain” of a battery pack. 
                        The BMS is a set of electronics that monitors and manages all of the battery’s performance. 
                        It also keeps the battery from operating outside of its safety margins, increasing its longevity and protecting the users. 
                        </p>
                        <img x-intersect="$el.classList.add('fadeInLtR-class')" class="z-10  md:-ml-24"  src="assets/imgs/batteries_bms_2.png" alt="">
                    </div>
                    <img class="p-8 justify-self-center self-start" src="assets/imgs/batteries_bms_white.png" alt="">
                </div>                             
            </section>

<!---Casing-->
         <section class="md:-mt-24 p-12 bg-[url('assets/imgs/batteries_3.png')] bg-no-repeat bg-left-top">
            <div class="relative lg:grid grid-cols-2 max-w-screen-xl mx-auto lg:items-center " >
                <div class=" lg:pl-24  p-8  pt-16 text-base  self-end bg-white">
                    <div class="text-7xl font-thin lg:-ml-16 text-black -mt-12 my-4 tracking-tight">casing_</div>
                    <p><span class="underline-6 font-semibold">Casing determines how all of the parts interface mechanically</span> </p>
                    <p>Optimal energy flow, easy interior access, resistance to temperature changes, dirt and humidity, battery health, user safety, components layout are key characteristics to keep track of.</p>
                    </br>
                    <p class="font-bold">We develop custom casings taking into account the specifications of each project. </p>
                </div>
                <img class="z-20 sm:scale-75 lg:-translate-x-6" src="assets/imgs/batteries_ebikes.jpg" alt=""><!---mt-24 -->
            </div>                             
        </section>   


<!---Cables-->        
        <section class="bg-edm-blue3">
            <div class="max-w-screen-xl mx-auto ">
                <div class="grid h-full md:grid-cols-2">
                    <div class="text-gray-200 p-24">
                        <h2 class="text-7xl font-thin lg:-ml-16 text-white my-4 tracking-tight">cable routing projects_</h2>
                        
                        <p class="py-8 text-base">
                            We work with the world's leading cable manufacturers.
                            We receive the new cable models before they are released.
                            <ul class="pl-6 text-base">
                                <li class="list-disc list-outside"> Selection of the most suitable connectors, check and design of all connections and cable dimensions </li>
                                <li class="list-disc list-outside">Prototype production, small series and mass production</li>
                                <li class="list-disc list-outside">Customized development of connectors for customers that appreciate details as differentiator</li>
                            </ul>
                        </p>
                    </div>
                    <div class="" x-intersect="$el.classList.add('fadeInRtL-class')">
                        <img class="h-full object-cover" src="assets/imgs/batteries-cables.webp" alt="">
                    </div>
                </div>
            </div>
        </section>


                   
<!---IoT and Prod--> 
        <section class="">
            <div class="max-w-screen-xl mx-auto py-24 px-24">
                <h2 class="text-7xl font-thin lg:-ml-16 text-black my-4 tracking-tight">development <span class="text-edm-blue3">&</span> production_</h2>
                <div class="md:grid grid-cols-3 gap-12 align-top">
                    <div class="py-8 grid grid-cols-1 content-start">
                        <div class=" my-4">
                            <svg id="Layer_3" data-name="Layer 3" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 96 98.82" class="h-24 w-24 ">
                                <defs>
                                    <style>
                                    .cls-1 {stroke: #00aad3;}
                                    .cls-1, .cls-2 {stroke-miterlimit: 10;}
                                    .cls-1, .cls-2, .cls-3, .cls-4 {stroke-linecap: round; stroke-width: 1.4px;}
                                    .cls-1, .cls-3, .cls-4 {fill: none;}
                                    .cls-2 {fill: #fff;}
                                    .cls-2, .cls-4 { stroke: #e74f3d;}
                                    .cls-3 {stroke: #a5a5a5;}
                                    .cls-3, .cls-4 {stroke-linejoin: round;}
                                    </style>
                                </defs>
                                <polyline class="cls-1" points="48.24 6.18 11.77 27.24 11.77 69.35 48.24 90.4"/>
                                <polyline class="cls-4" points="48.24 90.4 84.71 69.35 84.71 27.24 48.24 6.18"/>
                                <g>
                                    <line class="cls-3" x1="48.24" y1="22.83" x2="48.24" y2="73.76"/>
                                    <line class="cls-3" x1="70.29" y1="35.56" x2="26.18" y2="35.56"/>
                                    <line class="cls-3" x1="70.29" y1="61.03" x2="26.18" y2="61.03"/>
                                    <line class="cls-3" x1="70.29" y1="48.3" x2="26.18" y2="48.3"/>
                                    <line class="cls-3" x1="70.29" y1="35.56" x2="26.18" y2="61.03"/>
                                    <polygon class="cls-3" points="26.18 35.56 26.18 61.03 48.24 73.76 70.29 61.03 70.29 35.56 48.24 22.83 26.18 35.56"/>
                                </g>
                                <path class="cls-2" d="M62.01,32.89v26.33l-13.78,7.95-13.78-7.95v-26.33h27.55Z"/>
                                <polygon class="cls-1" points="38.34 45.72 38.34 50.91 40.48 52.15 42.62 50.91 42.62 45.72 38.34 45.72"/>
                                <polygon class="cls-1" points="46.1 45.72 46.1 50.91 48.24 52.15 50.37 50.91 50.37 45.72 46.1 45.72"/>
                                <polygon class="cls-1" points="46.1 36.53 46.1 41.72 48.24 42.95 50.37 41.72 50.37 36.53 46.1 36.53"/>
                                <polygon class="cls-1" points="46.1 54.92 46.1 60.11 48.24 61.34 50.37 60.11 50.37 54.92 46.1 54.92"/>
                                <polygon class="cls-1" points="53.86 45.72 53.86 50.91 55.99 52.15 58.13 50.91 58.13 45.72 53.86 45.72"/>
                            </svg>
                        </div>
                        <h5 class="text-2xl font-semibold py-4">Portugal Based</h5>
                        <ul class="pl-4">
                            <li class="list-disc list-outside">Close Project Monitoring</li>
                            <li class="list-disc list-outside">Seamless After-Sales Service</li>
                            <li class="list-disc list-outside">Local Industries</li>
                            <li class="list-disc list-outside">Full traceability assurance</li>
                            <li class="list-disc list-outside">Reduction of lead time and transport costs</li>
                            <li class="list-disc list-outside">Option for BMS design and production in Portugal</li>
                        </ul>
                    </div>
                    <div class="py-8 grid grid-cols-1 content-start">
                        <div class=" my-4">
                            <svg id="Layer_2" data-name="Layer 2" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 96 98.82" class="stroke-edm-red h-24 w-24 ">
                                <defs>
                                    <style>
                                    .cls-5 {fill: none; stroke-linecap: round; stroke-linejoin: round; stroke-width: 1.4px; }
                                    </style>
                                </defs>
                                <path class="cls-5" d="M70.11,60.7l-21.61,12.42-21.6-12.42L48.58,23.43l21.53,37.27Zm15.83,9.12l-15.83-9.12M48.5,5.25V73.12m-21.6-12.42l-15.83,9.12m74.87,0V26.77L48.5,5.25,11.07,26.77v43.04l37.44,21.52,37.44-21.52Z"/>
                            </svg>
                        </div>
                        <h5 class="text-2xl font-semibold py-4">IoT Development</h5>
                        <ul class="pl-4">
                            <li class="list-disc list-outside">Interface between LEV and cell phone via bluetooth (eliminating LCD need) <span class="text-edm-blue4 font-semibold"> LEV</span></li>                  
                            <li class="list-disc list-outside">Accelerometer to identify possible thefts and notify users<span class="text-edm-blue4 font-semibold"> LEV</span</li>
                            <li class="list-disc list-outside">For ebikes, integration with the electronic Axa lock, allowing you to lock your bike everywhere<span class="text-edm-blue4 font-semibold"> LEV</span</li>
                            <li class="list-disc list-outside">GSM/LTE used always or only in case of theft as of customer request - Small dimensions <span class="text-edm-blue4 font-semibold"> LEV</span</li>
                            <li class="list-disc list-outside">Low consumption<span class="text-edm-blue4 font-semibold"> LEV</span></li>
                            <li class="list-disc list-outside">Trip data can be sent in real time to the user’s smartphone by Bluetooth <span class="text-edm-blue4 font-semibold"> LEV</span/li>
                            <li class="list-disc list-outside">Integration with the EV's CANBUS protocol and configuration of the Controller and BMS parameters<span class="text-edm-blue4 font-semibold"> LEV & EV</span</li>
                            <li class="list-disc list-outside">Log of Alarms and Errors<span class="text-edm-blue4 font-semibold"> LEV & EV</span/li>
                            <li class="list-disc list-outside">Multiple sensors solution (temperature, inertia, pressure, location, etc)<span class="text-edm-blue4 font-semibold"> LEV & EV</span/li>
                            <li class="list-disc list-outside">Black Box log record <span class="text-edm-blue4 font-semibold"> EV</span/li>
                            <li class="list-disc list-outside">Wireless communication for cloud management and Active Learning <span class="text-edm-blue4 font-semibold"> EV</span/li>
                        </ul>
                    </div>
                    <div class="py-8 grid grid-cols-1 content-start">
                        <div class=" my-4">
                            <svg id="Layer_1" data-name="Layer 1" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 96 98.82" class="h-24 w-24 ">
                                <defs>
                                    <style>
                                    .cls-1 {fill: none;stroke: #00aad3;stroke-width: 1.4px;}
                                    </style>
                                </defs>
                                <line class="cls-1" x1="20.94" y1="64.15" x2="11.43" y2="69.58"/>
                                <line class="cls-1" x1="48.3" y1="5.72" x2="48.3" y2="16.76"/>
                                <line class="cls-1" x1="85.17" y1="69.58" x2="75.66" y2="64.15"/>
                                <polygon class="cls-1" points="85.17 69.58 85.17 27.01 48.3 5.72 11.43 27.01 11.43 69.58 48.3 90.87 85.17 69.58"/>
                                <polygon class="cls-1" points="34.62 24.66 34.62 40.45 48.3 48.35 61.98 40.45 61.98 24.66 48.3 16.76 34.62 24.66"/>
                                <polyline class="cls-1" points="34.62 40.45 20.94 48.35 20.94 64.15 34.62 72.05 48.3 64.15 48.3 48.35"/>
                                <polyline class="cls-1" points="48.3 64.15 61.98 72.05 75.66 64.15 75.66 48.35 61.98 40.45"/>
                                <polygon class="cls-1" points="40.38 27.98 40.38 37.13 48.3 41.7 56.22 37.13 56.22 27.98 48.3 23.41 40.38 27.98"/>
                                <polygon class="cls-1" points="26.7 51.68 26.7 60.82 34.62 65.39 42.54 60.82 42.54 51.68 34.62 47.11 26.7 51.68"/>
                                <polygon class="cls-1" points="54.06 51.68 54.06 60.82 61.98 65.39 69.9 60.82 69.9 51.68 61.98 47.11 54.06 51.68"/>
                            </svg>
                        </div>
                        <h5 class="text-2xl font-semibold py-4">Battery Production</h5>
                        <ul class="pl-4">
                            <li class="list-disc list-outside">Order management system with real-time customer monitoring</li>
                            <li class="list-disc list-outside">Battery warehousing in adequate storage conditions.</li>
                            <li class="list-disc list-outside">Set up a user profile and adapt the LEV's response to different situations: off-road, road, uphill, downhill, assistance levels depending on available battery capacity. </li>
                            <li class="list-disc list-outside">Online Diagnosis.</li>
                            <li class="list-disc list-outside">Ability to program remote assistance.</li>
                            <li class="list-disc list-outside">Customization with client requirements.</li>
                            <li class="list-disc list-outside">We work directly with the large cell producers and known brands (Samsung, LG) but we can offer lower cost solutions. </li>
                            <li class="list-disc list-outside">Thermal Studies</li>

                        </ul>                        
                    </div>
                </div>
            </div>
        </section>

        <section class="md:grid grid-cols-2 h-auto">
                <a href="baterias-residencial-en.php">
                    <div class="relative w-full bg-center bg-cover  bg-no-repeat bg-[url('assets/imgs/ES_2.jpg')] overflow-hidden" style="padding-bottom: 50%;">
                        <div class="absolute inset-0 flex flex-col items-center justify-center text-2xl font-semibold text-white md:hover:bg-edm-blue2/70 md:bg-transparent bg-edm-blue2/70">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16  text-white rotate-45 mb-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M8 7l4-4m0 0l4 4m-4-4v18" />
                            </svg>  
                            <p>Residential Units</p>
                        </div>
                    </div>
                </a>
                <a href="baterias-industrial-en.php">
                    <div class="relative w-full bg-center bg-cover  bg-no-repeat bg-[url('assets/imgs/ES_3.jpg')] overflow-hidden" style="padding-bottom: 50%;">
                        <div class="absolute inset-0 flex flex-col items-center justify-center text-2xl font-semibold text-white md:hover:bg-edm-orange/70 md:bg-transparent bg-edm-orange/70">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-16 w-16  text-white rotate-45 mb-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1" d="M8 7l4-4m0 0l4 4m-4-4v18" />
                            </svg>  
                            <p>ESS Energy Storage Systems</p>
                            <p>Industrial Aplications</p>
                        </div>
                    </div>
                </a>
            </section>



<!--PROJECT FORM-->
            <section class="relative z-10 bg-gray-200 py-12" >
                <div class="md:max-w-screen-xl mx-auto p-12 "  x-intersect="$el.classList.add('fadeUp-class')">
                <h2 class="text-4xl py-2 text-gray-800">Tell us what you need </h2>
                    <h1 class="py-2 mb-8 text-gray-800">We promise to get back to you as soon as possible</h1>
                    <?php
                        include('batteries-form-en.html')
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

