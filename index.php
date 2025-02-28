<!DOCTYPE html>
<html lang="cs-cz">

    <?php // head
    $head_data = [
        "title" => "KarMa car – car design studio",
        "description" => "Poskytujeme kompletní služby od návrhu grafického designu až po tisk a profesionální aplikaci fólií.",
        "styles" => ["style.css", "style-index.css"],
    ];
    require_once "./assets/head.php";
    ?>

    <body>
        <main>
            <?php // header
             $header_data = [
                $nav_bg_class = "landing-nav",
             ];
             require_once "./assets/header.php"; 
            ?>

            <article>
            <section id="landing-video">
                <div>
                    <video src="./videos/landing_page_video.mp4" muted autoplay playsinline>
                        Nenačteno
                    </video>
                </div>
            </section>

            <section id="company-descrip">
                <h2>Design studio</h2>
                <span>OLOMOUC A OKOLÍ</span>
                <p>
                Děláme, co nás baví a děláme to precizně. Každý projekt je pro nás jedinečný, a proto si zaslouží profesionální a kvalitní přístup.
                </p>
                <a href="#landing-services" class="button-second-dark">Zjistit více</a>
            </section>

            <section id="additional-services" class="row">
                <div class="row only-wide-custom">
                    <div class="d-none d-lg-flex col-lg-3 add-serv-arrow">
                        <div>Auta</div>
                    </div>
                    <div class="col-12 col-lg-9 flex-direction-column">
                        <div class="d-lg-none row add-serv-header">
                            Auta
                        </div>
                        <div class="row">
                            <div class="col">
                                <img src="./pictures/pickup_service_icon.png" alt="Pickup service icon">
                                <h2>Pick-up servis</h2>
                                <div id="services"></div>
                                <p>
                                Víme, jak cenný je váš čas. Vaše auto vyzvedneme, polepíme a dovezeme zpět K Vám. (Olomouc a okolí)
                                </p>
                            </div>
                            <div class="col">
                                <img src="./pictures/konz_des_icon.png" alt="Konzultace designu icon">
                                <h2>Konzultace designu</h2>
                                <p>
                                Společně s Vámi vytvoříme návrh designu, který bude odpovídat Vašim požadavkům a představám, ať už jde o detaily či větší motivy.
                                </p>
                            </div>
                            <div class="col">
                                <img src="./pictures/mob_pol_icon.png" alt="Mobilní polepy icon">
                                <h2>Mobilní polepy</h2>
                                <p>
                                V případě firemních, reklamních či dle domluvy jiných polepů, provedeme polepení přímo u Vás.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row flex-direction-column only-thin-custom">
                    <div class="row add-serv-header add-serv-header-sm">
                        Auta
                    </div>
                    <div class="row">
                        <div class="col-12">
                            <img src="./pictures/pickup_service_icon.png" alt="Pickup service icon">
                            <h2>Pick-up servis</h2>
                        </div>
                        <div class="col-12">
                            <img src="./pictures/konz_des_icon.png" alt="Konzultace designu icon">
                            <h2>Konzultace designu</h2>
                        </div>
                        <div class="col-12">
                            <img src="./pictures/mob_pol_icon.png" alt="Mobilní polepy icon">
                        <h2>Mobilní polepy</h2>
                    </div>
                    </div>
                </div>

                <div class="row only-wide-custom reverse-col">
                    <div class="d-none d-lg-flex col-lg-3 add-serv-arrow clip-path-reverse order-2">
                        <div>Domácnosti a provozovny</div>
                    </div>
                    <div class="col-12 col-lg-9 flex-direction-column order-1">
                        <div class="d-lg-none row add-serv-header">
                            Domácnoti a provozovny
                        </div>
                        <div class="row">
                            <div class="col">
                                <img src="./pictures/mobil_cr_icon.png" alt="Mobilní po celé ČR icon">
                                <h2>Mobilní po celé ČR</h2>
                                <div id="services"></div>
                                <p>
                                Dojedeme za Vámi kamkoliv. Vše domluvíme po telefonu a následně přijedeme už jen na na samotnou instalaci.
                                </p>
                            </div>
                            <div class="col">
                                <img src="./pictures/service247_icon.png" alt="Servise 24/7 icon">
                                <h2>Servis 24/7</h2>
                                <p>
                                Díky časové flexibilitě se Vám dokážeme přizpůsobit, abychom nenarušili chod domova či firmy.
                                </p>
                            </div>
                            <div class="col">
                                <img src="./pictures/wide_range_icon.png" alt="Široký sortiment icon">
                                <h2>Široký sortiment</h2>
                                <p>
                                Nabízíme opravdu velký výběr interiérových dekorových i okenních fólií s různými vlastnostmi.
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row flex-direction-column only-thin-custom">
                    <div class="row add-serv-header add-serv-header-sm">
                        Domácnosti a provozovny
                    </div>
                    <div class="row">
                        <div class="col-12">
                            <img src="./pictures/mobil_cr_icon.png" alt="Mobilní po celé ČR icon">
                            <h2>Mobilní po celé ČR</h2>
                        </div>
                        <div class="col-12">
                            <img src="./pictures/service247_icon.png" alt="Servise 24/7 icon">
                            <h2>Servis 24/7</h2>
                        </div>
                        <div class="col-12">
                            <img src="./pictures/wide_range_icon.png" alt="Široký sortiment icon">
                        <h2>Široký sortiment</h2>
                    </div>
                    </div>
                </div>
            </section>

            <section id="landing-services">
                <div class="only-wide">
                    <div class="row">
                        <div class="col-8 land-serv-img">
                            <img src="./pictures/lp_household_stickers.png" alt="Polep domácností a provozoven">
                        </div>
                        <div class="col-4 land-serv-content">
                            <h2>POLEP DOMÁCNOSTÍ</h2>
                            <p>
                            Rychle a jednoduše změníme vzhled vašeho nábytku nebo kuchyňské linky bez zbytečné rekonstrukce pomocí různých variant folií. Dodáme soukromí a ochranu před sluncem či zlepšíme tepelně-izolační vlastnosti okenními fóliemi.                            </p>
                            <a href="sluzby#domacnosti-provozovny" class="button-second-dark">Zjistit více</a>
                        </div>
                    </div>
                    <div class="row reverse-order">
                        <div class="col-8 land-serv-img">
                            <img src="./pictures/lp_bussiness_stickers.jpg" alt="Polep domácností a provozoven">
                        </div>
                        <div class="col-4 land-serv-content">
                            <h2>POLEP PROVOZOVEN</h2>
                            <p>
                            Zkrášlíme interiér nebo zviditelníme Vaše prostory dekorovými fóliemi či tištěnou reklamou. Nabízíme i velký sortiment atestovaných okenních fólií, ať už protislunečních, zrcadlových, designových tak i bezpečnostních.                            </p>
                            <a href="sluzby#domacnosti-provozovny" class="button-second-dark">Zjistit více</a>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-8 land-serv-img">
                            <img src="./pictures/lp_RP.PNG" alt="Reklamní polepy">
                        </div>
                        <div class="col-4 land-serv-content">
                            <h2>REKLAMNÍ POLEPY</h2>
                            <p>
                                Vaše značka si zaslouží být vidět.
                                </br>
                                Proměňte své firemní vozidlo v efektivní reklamní nástroj pomocí profesionálního polepu.
                            </p>
                            <a href="sluzby#reklamni-polepy" class="button-second-dark">Zjistit více</a>
                        </div>
                    </div>
                    <div class="row reverse-order">
                        <div class="col-8 land-serv-img">
                            <img src="./pictures/lp_DP.jpeg" alt="Designové polepy" />
                        </div>
                        <div class="col-4 land-serv-content">
                            <h2>DESIGNOVÉ POLEPY</h2>
                            <p>
                                Drobné či větší polepy, změna barvy nebo originální tématika, fantazii se meze nekladou, stačí jen nápad a s naší pomocí uděláme Váš vůz jedinečný.
                            </p>
                            <a href="sluzby#designove-polepy" class="button-second-dark">Zjistit více</a>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-8 land-serv-img">
                            <img src="./pictures/lp_D.jpg" alt="Dechrom" />
                        </div>
                        <div class="col-4 land-serv-content">
                            <h2>DECHROM</h2>
                            <p>
                                Pokud Vás již chromové doplňky na Vašem vozu nebaví, proč mu nedát eleganci a styl v podobě černých či barevně lesklých nebo matných detailů.                            
                            </p>
                            <a href="sluzby#dechrom" class="button-second-dark">Zjistit více</a>
                        </div>
                    </div>
                    <div class="row reverse-order">
                        <div class="col-8 land-serv-img">
                            <img src="./pictures/lp_PI.PNG" alt="Polep interiéru" />
                        </div>
                        <div class="col-4 land-serv-content">
                            <h2>POLEP INTERIÉRU VOZIDLA</h2>
                            <p>
                                Změňte interiér Vašeho vozu pomocí folií či alcantary, které nejen zlepší design a estetiku, ale také dodají potřebnou ochranu proti poškozením běžného provozu.                            
                            </p>
                            <a href="sluzby#polep-interieru" class="button-second-dark">Zjistit více</a>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-8 land-serv-img">
                            <img src="./pictures/lp_TAS.png" alt="Tonování autoskel a světel" />
                        </div>
                        <div class="col-4 land-serv-content">
                            <h2>TÓNOVÁNÍ AUTOSKEL A SVĚTEL</h2>
                            <p>
                                Chtěli byste získat více soukromí, ochránit se proti slunci a zamezit přehřívání interiéru či Vašemu vozu dodat styl? To vše budete mít díky tónovaným sklům.                            </p>
                            <a href="sluzby#autoskla-svetla" class="button-second-dark">Zjistit více</a>
                        </div>
                    </div>
                </div>

                <div class="only-thin">
                    <div class="card">
                        <img src="./pictures/lp_household_stickers.png" alt="Polep domácností a provozoven" class="card-img-top">
                        <div class="card-body">
                            <h2 class="card-title">POLEP DOMÁCNOSTÍ</h2>
                            <p class="card-text">
                                Rychle a jednoduše změníme vzhled vašeho nábytku nebo kuchyňské linky bez zbytečné rekonstrukce pomocí různých variant folií. Dodáme soukromí a ochranu před sluncem či zlepšíme tepelně-izolační vlastnosti okenními fóliemi.                            </p>
                            </p>
                            <a href="sluzby#domacnosti-provozovny" class="card-link button-second-dark">Zjistit více</a>
                        </div>
                    </div>
                    <div class="card">
                        <img src="./pictures/lp_bussiness_stickers.jpg" alt="Polep domácností a provozoven" class="card-img-top">
                        <div class="card-body">
                            <h2 class="card-title">POLEP PROVOZOVEN</h2>
                            <p class="card-text">
                                Zkrášlíme interiér nebo zviditelníme Vaše prostory dekorovými fóliemi či tištěnou reklamou. Nabízíme i velký sortiment atestovaných okenních fólií, ať už protislunečních, zrcadlových, designových tak i bezpečnostních.                            </p>
                            </p>
                            <a href="sluzby#domacnosti-provozovny" class="card-link button-second-dark">Zjistit více</a>
                        </div>
                    </div>
                    <div class="card">
                        <img src="./pictures/lp_RP.PNG" alt="Reklamní polepy" class="card-img-top">
                        <div class="card-body">
                            <h2 class="card-title">REKLAMNÍ POLEPY</h2>
                            <p class="card-text">
                                Vaše značka si zaslouží být vidět.
                                </br>
                                Proměňte své firemní vozidlo v efektivní reklamní nástroj pomocí profesionálního polepu.
                            </p>
                            <a href="sluzby#reklamni-polepy" class="card-link button-second-dark">Zjistit více</a>
                        </div>
                    </div>
                    <div class="card">
                        <img src="./pictures/lp_DP.jpeg" alt="Dechrom" class="card-img-top">
                        <div class="card-body">
                            <h2 class="card-title">DESIGNOVÉ POLEPY</h2>
                            <p class="card-text">
                                Drobné či větší polepy, změna barvy nebo originální tématika, fantazii se meze nekladou, stačí jen nápad a s naší pomocí uděláme Váš vůz jedinečný.                            </p>
                            <a href="sluzby#designove-polepy" class="card-link button-second-dark">Zjistit více</a>
                        </div>
                    </div>
                    <div class="card">
                        <img src="./pictures/lp_D.jpg" alt="Dechrom" class="card-img-top">
                        <div class="card-body">
                            <h2 class="card-title">DECHROM</h2>
                            <p class="card-text">
                                Pokud Vás již chromové doplňky na Vašem vozu nebaví, proč mu nedát eleganci a styl v podobě černých či barevně lesklých nebo matných detailů.                            </p>
                                <a href="sluzby#dechrom" class="card-link button-second-dark">Zjistit více</a>
                                </div>
                    </div>
                    <div class="card">
                        <img src="./pictures/lp_PI.PNG" alt="Polep interiéru" class="card-img-top">
                        <div class="card-body">
                            <h2 class="card-title">POLEP INTERIÉRU VOZIDLA</h2>
                            <p class="card-text">
                                Změňte interiér Vašeho vozu pomocí folií či alcantary, které nejen zlepší design a estetiku, ale také dodají potřebnou ochranu proti poškozením běžného provozu.                            
                            </p>
                            <a href="sluzby#polep-interieru" class="card-link button-second-dark">Zjistit více</a>
                        </div>
                    </div>
                    <div class="card">
                        <img src="./pictures/lp_TAS.png" alt="Tónování autoskel a světel" class="card-img-top">
                        <div class="card-body">
                            <h2 class="card-title">TÓNOVÁNÍ AUTOSKEL A SVĚTEL</h2>
                            <p class="card-text">
                                Chtěli byste získat více soukromí, ochránit se proti slunci a zamezit přehřívání interiéru či Vašemu vozu dodat styl? To vše budete mít díky tónovaným sklům.                            </p>
                            <a href="sluzby#autoskla-svetla" class="card-link button-second-dark">Zjistit více</a>
                        </div>
                    </div>  
                </div>
            </section>
            </article>

            <?php // footer
            require_once "./assets/footer.php"; 
            ?>
        </main>
    </body>
    <?php require_once "./assets/privacy-window.php"; ?>
</html>