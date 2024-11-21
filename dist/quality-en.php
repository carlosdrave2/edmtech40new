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

    <title>edmtech | Qualidade</title>
    <link rel="icon" type="image/x-icon" href="assets/imgs/favicon-07-1-32x32.png">

    
</head>
<body   x-data="{navbarOpen: false, scrolledFromTop: true}"  
        class="font-sora font-normal text-sm w-full text-edm-gray1 relative z-1 min-h-screen bg-white"> <!--comentado @scroll.window="window.pageYOffset > 60 ? scrolledFromTop = true : scrolledFromTop = false"-->
        
        <div class="fixed w-screen bg-black bg-opacity-0 z-50 transition duration-100" :class="{'bg-opacity-50': scrolledFromTop}" > <!--MENU-->
            <?php
                include("menu-en.html")
            ?>
        </div>

        <main class="relative z-10 bg-white ">



            <section class="flex text-base ">
                <div class="md:max-w-screen-xl mx-auto p-8 pt-24 pb-36 md:px-36 mt-12 md:mt-24">                   
                        
                        
                    <h3 class="text-5xl font-semibold text-gray-800 ">Quality</h3></br>

                    <div  class="mt-8">
        
                        <p>EDMTECH's Quality Policy is pervasive throughout the company and involves all employees, based on the following fundamental principles:</p></br>

                        <h2 ><span class="font-semibold">1. Customer Focus</span></h2></br>
                        
                        <p> · In pursuit of service excellence (anticipating market needs, customization and differentiation, trust, secrecy, and confidentiality);</p>

                        <p> · In compliance with all applicable product requirements;</p>

                        <p> · In assisting, resolving issues and constraints that arise;</p>

                        <p> · In respecting outlined deadlines;</p></br>

                        <h2 ><span class="font-semibold">2. Commitment and Competence of Our Team</span></h2></br>

                        <p>We believe that the best work is done in teams, so we strive to:</p>

                        <p> · Create a team that complements each other, respects each other, and shares knowledge to provide the best service;</p>

                        <p> · Establish mechanisms for monitoring and continuous improvement of our activities;</p>

                        <p> · Commitment from all employees through internal communication, promotion of skill development, motivation for continuous improvement, and recognition of individual and collective performance.</p></br>

                        <h2 ><span class="font-semibold">3. Involvement and Competence of Suppliers and Partners</span></h2></br>

                        <p>We aim to maintain relationships with our suppliers and external entities based on a partnership logic, making them aware of the importance of their contribution to the company's performance.</p>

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
            include('footer-en.php')
    ?>
<!--END-FOOTER-->    

<!--SCRIPTS-->
    <script src="scripts.js"></script> 
</body>
</html>

