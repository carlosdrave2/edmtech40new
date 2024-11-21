<?php
    include('submit.php')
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

    <title>edmtech | Contacts</title>
    <link rel="icon" type="image/x-icon" href="assets/imgs/favicon-07-1-32x32.png">

    
</head>
<body x-data="{navbarOpen: false, scrolledFromTop: false}"  @scroll.window="window.pageYOffset > 60 ? scrolledFromTop = true : scrolledFromTop = false" class="font-sora font-normal text-sm w-full text-edm-gray1"> <!--comentado @scroll.window="window.pageYOffset > 60 ? scrolledFromTop = true : scrolledFromTop = false"-->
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
            <header class="flex flex-row items-center bg-edm-blue2 h-[60vh]">
                <div class="md:max-w-screen-xl w-full mx-auto"> <!---->
                    <div class="md:flex md:justify-between md:px-24">
                        <h2 class="p-8  text-5xl text-white font-medium ">
                            <p>contacts</p>
                        </h2>
                        <img src="assets/imgs/contacts_header.png" alt="">
                    </div>    
                </div>
            </header>
<!--END - HEADER-->


<!--CONTACTOS-->
            <section class="relative z-10 bg-white " >
                <div class="md:max-w-screen-xl mx-auto md:grid grid-cols-2 ">
                    <div class="pl-24 pt-28 md:pt-12 pr-12">
                        <p class="text-2xl font-light text-black">Send us a message, we'll get back to you a soon as possible.</p>
                        <ul class="pt-8 pl-8 font-medium">
                            <li class="flex pt-4"><svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-edm-blue3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z" />
                                </svg>
                                <p class="text-md pl-2 mt-px">info@edmtech.pt
                            <li class="flex pt-4"><svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-edm-blue3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                                </svg>
                                <p class="text-md pl-2 mt-px">Rua das Sudas s/n, 3770-067 Oiã, Portugal</p>                               
                            </li>
                            <li class="flex pt-4"><svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-edm-blue3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                                </svg>
                                <p class="text-md pl-2 mt-px">40°32'21. 8°31'42., R. 5 0"N</p>
                            </li>
                            <li class="flex pt-4"><svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-edm-blue3" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                <path strokeLinecap="round" strokeLinejoin="round" d="M10.5 1.5H8.25A2.25 2.25 0 0 0 6 3.75v16.5a2.25 2.25 0 0 0 2.25 2.25h7.5A2.25 2.25 0 0 0 18 20.25V3.75a2.25 2.25 0 0 0-2.25-2.25H13.5m-3 0V3h3V1.5m-3 0h3m-3 18.75h3" />                               
                                </svg>
                                <p class="text-md pl-2 mt-px">(+351) 234 728 345 &ensp; :: Call to Landline Network ::</p>
                            </li>
                        </ul>
                    </div>
                    <div class="mx-12 md:ml-0 lg:mr-36 bg-edm-blue3 md:-mt-8 mt-12 p-12" x-intersect="$el.classList.add('fadeUp-class')" > <!--email form-->
                        <?php
                            include('contact-form-en.html')
                        ?>
                        <div class="text-white mt-2" id="result">
                            <?php
                                if ($emailSentSuccessfully === true) {
                                    echo '<div id="success"></div>';
                                } else {
                                    echo '<div id="fail"></div>';
                                }
                            ?>
                        </div>

                    </div> <!--END email form-->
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
                            <a href="casos_estudo-en.php"><svg xmlns="http://www.w3.org/2000/svg" class="h-8 w-8  text-white " fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7l4-4m0 0l4 4m-4-4v18" />
                            </svg></a>
                        </div>
                        <h3 class="font-bold text-2xl text-center mt-8 text-black">
                            Case Studies
                        </h3>
                        <p class="text-center mt-4">Our Case Studies are detailed explorations of different projects we worked on, what we created in the end and how.</p>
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
<!--END-FOOTER-->    

<!--SCRIPTS-->
    <script src="scripts.js"></script> 
</body>
</html>

