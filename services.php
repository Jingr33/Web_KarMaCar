<!DOCTYPE html>
<html lang="cs-cz">

    <?php // head
    $head_data = [
        "title" => "Služby – KarMa car",
        "description" => "",
        "styles" => ["style.css", "style-services.css"],
    ];
    require_once "./assets/head.php";
    ?>

    <body>
        <main>
            <?php // header
             $header_data = [
                $nav_bg_class = "page-nav",
             ];
             require_once "./assets/header.php"; 
            ?>

            <article>
                <?php
                $page_header_data = [
                    "src" => "./pictures/top_img_services.png",
                    "alt" => "Služby - úvodní obrázek",
                    "header" => "Služby",
                    "text" => "",
                    "dark_bg" => true,
                ];
                require_once "./assets/page-header.php";
                ?>

                <section id="services">
                    <?php
                    $service_data = [
                        "id" => "autoskla-svetla",

                        "header1" => "Tónování autoskel a světel",

                        "p" => ["Hledáte způsob, jak zvýšit komfort a bezpečnost vašeho vozidla? Naše profesionální tónování autoskel je přesně to, co potřebujete.","Specializujeme se na kvalitní tónování autoskel pro všechny typy vozidel bez demontáže. Používáme kvalitní fólie, které splňují požadavky vyhlášek Ministerstva dopravy a jsou opatřeny atestem s osvědčením provedené instalace.", "Používáme velkou škálu barevných různě propustných, keramických či bezpečnostních fólií."],

                        "header2" => "Výhody tónování autoskel",

                        "block_headers" => ["Ochrana před UV zářením", "Zvýšení soukromí", "Redukce tepla", "Snížení oslnění", "Bezpečnost"],

                        "block_texts" => ["Námi používané fólie mají vysoce účinný UV filtr, který zadržuje minimálně 99% škodlivého záření.", "Zatmavená okna poskytují větší soukromí a chrání Vás a Váš majetek před zvídavými pohledy.", "Použití fólií snižuje teplotu uvnitř vozidla, což přináší větší komfort a zároveň zabraňuje přehřívání interiéru", "Fólie efektivně snižují oslnění od slunce i světlometů ostatních vozidel, což zlepšuje Váši jízdu za slunečných dní či při snížené viditelnosti.", "Bezpečnostní fólie jsou ideální pro zvýšenou ochranu skla před vysypáním i případně proti vniknutí do vozidla."],

                    ];
                    require "./assets/services_structure.php";
                    require "./assets/services_button.php";

                    $service_data = [
                        "id" => "designove-polepy",

                        "header1" => "Designové polepy",

                        "p" => ["Vytvořte si s námi jedinečný vzhled pro Vaše vozidlo nebo motorku pomocí našich barevných folií nebo fólií s vlastním designem.", "Nabízíme originální designové polepy vozidel i jejich jednotlivých částí, od kapoty přes střechy až po zrcátka nebo změníme barvu Vašeho vozu bez nutnosti lakování.", "Poskytujeme kompletní služby od návrhu grafického designu až po tisk a profesionální aplikaci fólií. Vylepšete svůj vůz, motorku nebo dokonce i dětské autíčko či těžkou techniku jako třeba bagr.", "Můžete přijít s vlastním návrhem, který s Vámi zrealizujeme, nebo s představou, které jsme za pomoci naši grafiky schopni vdechnout život a převést ji na Váš vůz", "Wrap fólie nejen zlepší vzhled a udělá Vaše vozidlo originálním a nepřehlédnutelným na silnicích, ale také chrání lak vozu před poškozením, škrábanci a povětrnostními vlivy. Velkou výhodou je snadná a rychlá změna, přelepení nebo dolepení."],

                        "header2" => "",
                        "block_headers" => [],
                        "block_texts" => [],
                    ];
                    require "./assets/services_structure.php";
                    require "./assets/services_button.php";

                    $service_data = [
                        "id" => "dechrom",

                        "header1" => "Dechrom",

                        "p" => ["Polep chromových částí vozidla je ideálním řešením pro ty, kteří chtějí jednoduše dodat svému vozidlu styl nebo eleganci. Nabízíme různé barevné varianty ať už lesklé či matné."],

                        "header2" => "Výhody dechromu",

                        "block_headers" => ["Moderní vzhled", "Ochrana", "Reverzibilita"],
                        
                        "block_texts" => ["Dodá Vašemu vozu čistý elegantní či sportovní vzhled lesklém nebo matném provedení.", "Fólie nejen mění vzhled, ale také chrání původní chromové části před poškozením a škrábanci.", "Pokud se někdy rozhodnete vrátit k původnímu vzhledu nebo budete chtít jinou variantu, fólii lze jednoduše odstranit bez poškození původního povrchu."],
                    ];
                    require "./assets/services_structure.php";
                    require "./assets/services_button.php";
                    
                    $service_data = [
                        "id" => "reklamni-polepy",
                        "header1" => "Reklamní polepy",

                        "p" => ["Naše společnost nabízí špičkové služby v oblasti reklamního polepu firemních automobilů a dodávek. Potřebujete-li jednoduchý a čistý design či komplexní grafiku, díky našim službám budou Vaše vozidla vynikat na každé cestě.", "Nabízíme realizaci polepu včetně vytvoření designu nebo polep Vaší stávající reklamy.", "Vaše firemní vozidlo se stane mobilním billboardem, který propaguje vaši značku 24 hodin denně, 7 dní v týdnu. Dobře navržený polep přitahuje pozornost a zvyšuje povědomí o Vaší značce kamkoliv Vaše vozidla pojedou.", "Polep je snadno odstranitelný nebo vyměnitelný, což vám umožňuje měnit design podle potřeby bez poškození povrchu vozidla.", "Orientační ceny jednotlivých balíčků uvidíte v našem ceníku, samozřejmě vše se řeší individuálně pro Vaši spokojenost. Můžete využít i našich možností pick-up servisu či mobilních polepů, kdy polep Vašeho vozového parku zrealizujeme i přímo u Vás."],

                        'header2' => "Naše služby zahrnují",
                        "block_headers" => ["Kompletní reklamní polep", "Částečný polep", "Grafický návrh nového loga", "Konzultace a návrh designu"],
                        "block_texts" => ["Pokryjeme vaše vozidlo kompletní reklamní grafikou, která zahrnuje logo, kontaktní informace, slogan a všechny další požadované prvky. Váš vůz bude na silnici nepřehlédnutelný.", "Preferujete-li decentnější přístup, nabízíme částečné polepy, které zvýrazní konkrétní části vašeho vozidla – boky, zadní část nebo kapotu a další.", "Potřebujete nové logo nebo chcete osvěžit stávající? Pomůžeme Vám navrhnout moderní a zapamatovatelný design, který bude ladit s celkovým designem polepu.", "Společně s vámi vytvoříme návrh designu, který bude přesně odpovídat vašim představám. Naše konzultace zahrnuje návrh celkového vzhledu vozidla včetně barev, stylu a rozmístění jednotlivých prvků."],
                    ];
                    require "./assets/services_structure.php";
                    require "./assets/services_button.php";

                    $service_data = [
                        "id" => "polep-interieru",

                        "header1" => "Polep interiéru vozidla",

                        "p" => ["Přeměňte interiér vašeho vozu pomocí kvalitních wrap fólií nebo alcantary, které zlepší estetiku a ochrání vaše vozidlo před poškozením.", "V naší nabídce služeb se specializujeme na polepy částí interiéru vozidla. Ať už hledáte ochranu, chcete změnit barvu nebo vytvořit unikátní design na míru.", "Nabízíme klasický dechrom interiéru, různé barevné varianty či vlastní design. Dodáme interiéru Vašeho vozu jedinečný osobitý styl vlastním potiskem.
                        Nabízíme také variantu alcantary v mnoha barvách."],

                        "header2" => "Výhody polepu interiéru",

                        "block_headers" => ["Ochrana", "Snadná změna"],

                        "block_texts" => ["Při běžném užívání se málokdo vyhne oděrkům či škrábancům v různých částech interiéru. Místo drahých oprav či maskování těchto poškození obzvláště plastových částí lze při poškození fólii jednoduše sundat a nalepit novou rychle, snadno a levněji.", "Máte barevnou představu, která by lépe ladila s vaším stylem? Nabízíme širokou škálu barevných fólií i alcantary, které umožňují kompletní změnu vzhledu interiérových plastů od klasických odstínů až po výrazné a netradiční barvy či použití vlastního potisku – vaše možnosti jsou neomezené."],
                    ];
                    require "./assets/services_structure.php";
                    ?>
                    <div class="row">
                        <div class="col-12 bigger">
                            <span class="details-underline">Varianty:</span>
                            dechrom (černá matná nebo lesk), barevné fólie, alcantary, potisk vlastní design
                        </div>
                    </div>
                    <?php require "./assets/services_button.php"; ?>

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
                    <?php require "./assets/services_button.php"; ?>
                </section>

            </article>

            <?php // footer
            require_once "./assets/footer.php"; 
            ?>
        </main>
    </body>
    <?php require_once "./assets/privacy-window.php"; ?>
</html>

<?php unset($header1, $p, $header2, $block_headers, $block_texts); ?>