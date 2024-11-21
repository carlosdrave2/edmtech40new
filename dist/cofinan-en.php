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
    
    <title>edmtech | Projects</title>
    <link rel="icon" type="image/x-icon" href="assets/imgs/favicon-07-1-32x32.png">
    
</head>
<body   x-data="{navbarOpen: false, scrolledFromTop: true}"  
        class="font-sora font-normal text-sm w-full text-edm-gray1 relative z-1 min-h-screen bg-white"> <!--comentado @scroll.window="window.pageYOffset > 60 ? scrolledFromTop = true : scrolledFromTop = false"-->
        
        <div class="fixed w-screen bg-black bg-opacity-0 z-50 transition duration-100" :class="{'bg-opacity-50': scrolledFromTop}" > <!--MENU-->
            <?php
                include("menu-en.html")
            ?>
        </div>

        <main  class="relative z-10 bg-white ">

        <section class="py-12">
                <div class="md:max-w-screen-xl mx-auto md:grid grid-cols-1 pt-32  mb-16 " >
                    <h3 class="text-4xl font-semibold">Projects</h3>
                </div>
                <div class="md:max-w-screen-xl mx-auto mb-16 pl-8   border-l border-black">
                    
                    <div  class="mt-8">
                        <p class="mb-2"><span class="font-semibold">Project Name​:</span> PRODUCTIVE INNOVATION: COVID19</p>
                        <p class="mb-2"><span class="font-semibold">Project Code:</span> CENTRO-02-08B9-FEDER-049192</p>
                        <p class="mb-2"><span class="font-semibold">Main Objective:</span> Strengthen the competitiveness of SMEs</p>
                        <p class="mb-2"><span class="font-semibold">Intervention Region:</span> Center</p>
                        <p class="mb-2"><span class="font-semibold">Beneficiary Entity: </span> EDMTECH</p> 
                        <p class="mb-2"><span class="font-semibold">Approval Date:</span> 09-07-2020</p>
                        <p class="mb-2"><span class="font-semibold">Start Date:</span> 14-07-2020</p>
                        <p class="mb-2"><span class="font-semibold">Completion Date:</span> 14-01-2021</p>
                        <p class="mb-2"><span class="font-semibold">Total Eligible Cost:</span> 472.673,08€</p>
                        <p class="mb-2"><span class="font-semibold">Financial support from the European Union:</span> ERDF – 378.138,46 EUR</p>
                        <p class="mb-2"><span class="font-semibold">Objectives, activities, and expected/achieved results:</span> Production of disinfection robots using ultraviolet light, ozone, and disinfection vaporization.</p> 
                        <p class="mb-3 font-semibold">Cofinancing:</p>
                        <img class="w-1/3" src="assets/imgs/financiamento.png" alt="">
                    </div>

                </div>
                
                <div class="md:max-w-screen-xl mx-auto mb-16 pl-8 border-l border-black">
                    <p class="mb-2 font-semibold text-lg"> Agenda: NGS - New Generation Storage</p>
                    <p class="mb-2"><span class="font-semibold">Consortium Leader:</span>  DST SOLAR,S.A</p>
                    <p class="mb-2"><span class="font-semibold">Agenda Description:</span>  The New Generation Storage (NGS) Innovation Pact is fully aligned with the European Union's energy transition strategy until 2040, and the challenge for full electrification of mobility by 2035. Based on a model structured into 8 Work Packages that encompass the entire value chain of component production, packs, and battery recycling, it aims to add value at each stage of the process, culminating in a common goal: creating a new technological ecosystem in the battery area that will stand out the national industry in the global market. Through the cooperation of 47 entities, the aim is to structurally transform the national productive fabric, creating the necessary conditions—at a technological and human resources level—for an industrial ecosystem capable of mass production of innovative technologies, and a complete value chain that allows for world-reference end-of-life management.</p>
                    <p class="mb-2"><span class="font-semibold">Start Date:</span>  01-01-2022</p>
                    <p class="mb-2"><span class="font-semibold">Completion Date:</span>  31-12-2025</p>
                    <p class="mb-2"><span class="font-semibold">Investment:</span>  194 801 930,98 €</p>

                    <p class="mb-2"><span class="font-semibold">Objectives, activities, and expected/achieved results: </span> 
                    WP 3 "Battery Assembly" plans to install three productive assembly lines for stationary battery modules for the automotive industry; it also plans the integration of cabling, connectors, and enclosures, as well as energy management systems and control electronics, modeling, and development of the proposed product. WP 6 "Training and Advanced Courses" is transversal to the entire NGS Innovation Pact and aims to empower human resources in companies involved in the NGS, as well as provide highly specialized training for future master's and doctoral students, promoting technical and university qualifications in companies.</p>

                    <p class="mb-2"><span class="font-semibold">Beneficiary Entity:</span>  EDMTECH, LDA</p>
                    <p class="mb-2"><span class="font-semibold">Beneficiary Entity Investment:</span>  8 291 740,00€</p>
                    <p class="mb-3 font-semibold">Cofinancing:</p>
                    <img class="w-1/3" src="assets/imgs/financiamento-02.png " alt="">
                </div>

                <div class="md:max-w-screen-xl mx-auto mb-16 pl-8 border-l border-black">
                    <p class="mb-2 font-semibold text-lg"> AM2R | Mobilizing Agenda for Business Innovation in the Two-Wheel Sector</p>
                    <p class="mb-2"><span class="font-semibold">Consortium Leader:</span>  POLISPORT PLÁSTICOS</p>
                    <p class="mb-2"><span class="font-semibold">Agenda Description:</span>  AM2R consists of entities capable of producing internally and making the sector autonomous with a supply chain fully integrated into the value chain, creating a more competitive offer in the global market with two-wheel vehicles "100% made in Portugal".</p>
                    <p class="mb-2"><span class="font-semibold">Objective:</span>  perationalize intervention in priority areas in the value chain that will transform the national productive profile and develop a new specialization profile in the sector.</p>
                    <p class="mb-2"><span class="font-semibold">Agenda Investment:</span>  213 739 775,68€</p>                
                    <p class="mb-2"><span class="font-semibold">Beneficiary Entity:</span>  EDMTECH,Lda.</p>
                    <p class="mb-2"><span class="font-semibold">Beneficiary Investment:</span>  842 546,28€</p>
                    <p class="mb-3 font-semibold">Cofinancing:</p>
                    <img class="w-1/3" src="assets/imgs/financiamento-02.png " alt="">
                </div>

                <div class="md:max-w-screen-xl mx-auto mb-16 pl-8 border-l border-black">
                    <p class="mb-2 font-semibold text-lg"> Be.Neutral | Mobility Agenda for Carbon Neutrality in Cities</p>
                    <p class="mb-2"><span class="font-semibold">Consortium Leader:</span>  NOS COMUNICAÇÕES, S.A.</p>
                    <p class="mb-2"><span class="font-semibold">Agenda Description:</span>  Be.Neutral aims to position Portugal as an exporter of cyber-physical mobility products with zero carbon emissions for cities around the world. It was designed from the opportunity to develop, industrialize, and operate new mobility products and services (physical devices, connectivity, and data science platforms), with the capability of quantifying emissions in real-time to accelerate carbon neutrality by 2030.</p>
                    <!-- <p class="mb-2"><span class="font-semibold">Objective:</span>  </p> -->
                    <p class="mb-2"><span class="font-semibold">Agenda Investment:</span>  221 376 867,92€</p>                
                    <p class="mb-2"><span class="font-semibold">Beneficiary Entity:</span>  EDMTECH,Lda.</p>
                    <p class="mb-2"><span class="font-semibold">Beneficiary Investment</span>  3 980 831,47€</p>
                    <p class="mb-3 font-semibold">Cofinancing:</p>
                    <img class="w-1/3" src="assets/imgs/financiamento-02.png " alt="">
                </div>
            </section>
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
            include('footer-en.php')
    ?>
<!--END-FOOTER-->    

<!--SCRIPTS-->
    <script src="scripts.js"></script> 
</body>
</html>

