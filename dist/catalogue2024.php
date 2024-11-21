<?php
    include('submit-catalogue.php')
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

<!--END - HEADER-->


<!--CONTACTOS-->
            <section class="relative z-10 bg-white flex  justify-center" >
                <div class="md:max-w-screen-xl mx-auto mt-12 md:mt-24 p-8">
                    <div class=" max-w-xl  mb-36">
                        <p class="text-2xl md:text-3xl font-semibold text-gray-800">Thank you for your interest!</p>
                        <p class="text-2xl md:text-3xl font-semibold text-gray-800">Please provide some information so we can <span class=" text-edm-blue4">send you our offers</span></p>
                        

                            <div class="bg-edm-blue3 mt-8 p-6 md:p-12" > <!--email form x-intersect="$el.classList.add('fadeUp-class')"-->
                                <?php
                                    include('catalogue-form-en.html')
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
                            </div>
                        <!--END email form-->
                    </div>
                </div>
            </section>
            
<!--END-CONTACTOS-->

<!--OUTROS-->
            <!-- <section class="relative z-10 bg-white ">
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
            </section> -->
<!--END OUTROS-->
            <div class="grid grid-cols-5">
                <div class="border-t-4 border-edm-red"></div>
                <div class="border-t-4 border-edm-orange"></div>
                <div class="border-t-4 border-edm-blue2"></div>
                <div class="border-t-4 border-edm-blue3"></div>
                <div class="border-t-4 border-y-edm-blue4"></div>
            </div>

        </main>
    </div>

<!--FOOTER-->
    <?php
        include('footer-en.php')
    ?>
<!--END-FOOTER-->    

<!--SCRIPTS-->
    <script src="scripts_catalogue.js"></script> 
</body>
</html>

