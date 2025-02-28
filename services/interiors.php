<!DOCTYPE html>
<html lang="cs-cz">

    <?php // head
    $head_data = [
        "title" => "Domácnosti a provozovny – KarMa car",
        "description" => "",
        "styles" => ["style.css", "style-services.css"],
    ];
    require_once "../assets/head.php";
    ?>

    <body>
        <main>
            <?php // header
             $header_data = [
                $nav_bg_class = "page-nav",
             ];
             require_once "../assets/header.php"; 
            ?>

            <article>
                <?php
                $page_header_data = [
                    "src" => "./pictures/top_img_interiors.png",
                    "alt" => "Domácnosti a interiéry - úvodní obrázek",
                    "header" => "Služby – domácnosti a interiéry",
                    "text" => "",
                    "dark_bg" => true,
                ];
                require_once "../assets/page-header.php";
                ?>

                <section id="services">
                <div id="domacnosti-provozovny" class="row scroll-margin">
                        <h2>Polep domácností a provozoven</h2>
                        <div class="row">
                            <div class="row">
                                <h3>Polep domácnosti</h3>
                            </div>
                            <div class="row">
                                <p>
                                    Proměňte svůj domov snadno, rychle a bez nákladné rekonstrukce. Nabízíme Vám profesionální polepy nábytku a oken.
                                </p>
                            </div>
                            <div class="row">
                                <div class="col-12 col-lg-6">
                                    <span class="details-underline">Polepy nábytku:</span>
                                        </br>
                                    Proměňte starý nábytek v nový díky polepům. Vyberte si z široké škály dřevěných dekorů, moderních jednobarevných designů nebo kreativních vzorů. Vaše kuchyňská linka, šatní skříň nebo komoda získá vzhled.</div>
                                <div class="col-12 col-lg-6">
                                    <span class="details-underline">Polepy oken:</span>
                                        </br>
                                    Získejte více soukromí, lepší ochranu před sluncem nebo jedinečný design </br> Nabízíme široký výběr fólií:
                                    <ul>
                                        <li><strong>Tmavé fólie</strong> pro snížení průniku světla.</li>
                                        <li><strong>Mléčné fólie</strong> pro větší soukromí.</li>
                                        <li><strong>Dekorativní vzory</strong>, které dodají vašim oknům jedinečný vzhled.</li>
                                    </ul>
                                </div>
                            </div>

                            <div class="row">
                                <h3>Polep firem a provozoven</h3>
                            </div>
                            <div class="row">
                                <p>
                                    Dejte své firmě moderní a profesionální vzhled díky našim polepům na nábytek, okna a výlohy.
                                </p>
                            </div>
                            <div class="row">
                                <div class="col-12 col-lg-6">
                                    <span class="details-underline">Polepy nábytku a skel:</span>
                                        </br>
                                    Nabízíme Vám možnost proměnit interiér vaší kanceláře nebo provozovny pomocí stylových fólií na nábytek a okna. Jedná se o skvělou volbu pro firemní prostory, které chcete sladit s vaším vizuální identitou.
                                </div>
                                <div class="col-12 col-lg-6">
                                    <span class="details-underline">Polepy výloh:</span>
                                        </br>
                                    Využijte prostor výloh naplno.
                                    <ul>
                                        <li><strong>Okenní fólie</strong> pro soukromí nebo designový efekt.</li>
                                        <li><strong>Tisk na fólie</strong> – vytvoříme pro vás poutavé reklamní prvky, které přitáhnou pohledy vašich zákazníků.</li>
                                    </ul>
                                </div>
                            </div>
                            <div class="row">
                                <p>
                                    Naše polepy nejen zkrášlí vaše prostory, ale také zlepší jejich funkčnost a atraktivitu pro zákazníky.
                                </p>
                            </div>
                        </div>
                    </div>
                </section>

            </article>

            <?php // footer
            require_once "../assets/footer.php"; 
            ?>
        </main>
    </body>
    <?php require_once "../assets/privacy-window.php"; ?>
</html>

<?php unset($header1, $p, $header2, $block_headers, $block_texts); ?>