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
                    "alt" => "Domácnosti a provozovny - úvodní obrázek",
                    "header" => "Služby – domácnosti a interiéry",
                    "text" => "",
                    "dark_bg" => true,
                ];
                require_once "../assets/page-header.php";
                ?>

                <section id="services">
                    <?php
                        $service_data = [
                            "id" => "domacnosti",
                            "header1" => "Polepy domácností",

                            "p" => ["Proměňte svůj domov snadno, rychle a bez nákladné rekonstrukce. Nabízíme Vám profesionální polepy nábytku a oken."],

                            'header2' => "",
                            "block_headers" => [],
                            "block_texts" => [],
                        ];
                        require "../assets/services_structure.php";
                    ?>
                    <div class="row">
                        <h3>Polepy nábytku</h3>
                    </div>
                    <div class="row">
                        <p>
                        Proměňte starý nábytek v nový díky polepům s různými dekory a barvami. Vyberte si až ze 470 vzorů – z reálných imitací dřeva, kamene, mramoru, barvy, látky, kůže, kovu či lesklých glitterů. Vaše kuchyňská linka, šatní skříň nebo komoda získá nový vzhled.
                        </p>
                        <p>
                        Používáme vysoce kvalitní fólie s dlouholetou zárukou, které lze použít prakticky na každý typ materiálu, od dřevěných skříní, kuchyňských linek, dveří až po lednice. Fólie jsou omyvatelné, vodě a otěru odolné a trvanlivé.
                        </p>
                        <span class="block-header">Přednosti a výhody:</span>
                        <br/>
                        <ul class="padding2em">
                            <li>Odolnost vůči teplu a vlhkosti</li>
                            <li>Nízké náklady, které jsou až o 50% nižší než při tradiční renovaci</li>
                            <li>Kvalita materiálu i konečného výsledku</li>
                            <li>10 let záruky na odlepení, popraskání zežloutnutí</li>
                            <li>Rychlá a čistá instalace</li>
                        </ul>
                    </div>

                    <div class="row">
                        <h3>Polepy oken</h3>
                    </div>
                    <div class="row">
                        <p>
                        Chraňte svůj interiér, zvyšte bezpečnost a užijte si maximální soukromí s našimi špičkovými okenními fóliemi. Nabízíme širokou škálu vysoce kvalitních fólií pro různé potřeby – od protislunečních, bezpečnostních, tepelně izolačních, privátních až po inteligentní samozatmavovací varianty.
                        </p>
                        <p>
                        Všechny naše fólie jsou certifikované a splňují přísné bezpečnostní normy. Bezpečnostní fólie jsou navíc schváleny a uznávány pojišťovnami, což může pomoci splnit podmínky pro pojištění vaší nemovitosti.
                        </p>
                        <p>
                        Fólie nevyžadují žádnou speciální údržbu, omyvatelné jsou běžnými prostředky, nejdříve však až po 30 dnech po montáži.
                        </p>
                    </div>
                    <div class="row">
                        <a href="/sluzby/interiery#okenni-folie" id="href-okenni-folie">
                            Podívejte se na nabídku okenních fólií
                        </a>
                    </div>
                    <?php require "../assets/services_button.php"; ?>

                    <?php
                        $service_data = [
                            "id" => "provozovny",
                            "header1" => "Polepy provozoven",

                            "p" => ["Dejte své provozovně moderní a profesionální vzhled díky našim polepům na nábytek, okna a výlohy. Nabízíme širokou škálu možností designu, soukromí či reklam."],

                            'header2' => "",
                            "block_headers" => [],
                            "block_texts" => [],
                        ];
                        require "../assets/services_structure.php";
                    ?>
                    
                    <div class="row">
                        <h3>Polepy interiéru a jejich prvků</h3>
                    </div>
                    <div class="row">
                        <p>
                        Stejně jako u domácností vám nabízíme možnost proměnit interiér vaší kanceláře nebo provozovny pomocí stylových fólií na nábytek, dveře či jiné objekty z různých materiálů. Skvělá volba pro firemní prostory, které chcete sladit s vaším vizuálním stylem.
                        </p>
                        <p>
                        Používáme vysoce kvalitní fólie s dlouholetou zárukou, které lze použít prakticky na každý typ materiálu. Fólie jsou omyvatelné, vodě a otěru odolné a trvanlivé.
                        </p>
                        <span class="block-header">Přednosti a výhody:</span>
                        <br/>
                        <ul class="padding2em">
                            <li>Odolnost vůči teplu a vlhkosti</li>
                            <li>Nízké náklady, které jsou až o 50% nižší než při běžné renovaci</li>
                            <li>Kvalita materiálu i konečného výsledku</li>
                            <li>10 let záruky na odlepení, popraskání a zežloutnutí</li>
                            <li>Rychlá a čistá instalace</li>
                        </ul>
                    </div>

                    <div class="row">
                        <h3>Reklamní polepy</h3>
                    </div>
                    <div class="row">
                        <p>
                        Pokud hledáte možnosti reklamy pro Vaše prostory, pomůžeme Vám s designem loga, sladěním barev, aby reklama vynikla naplno a upoutala pozornost. Případně pokud máte již vlastní reklamu zpracovanou, nabízíme tisk i samotnou montáž.
                        </p>
                        <p>
                        Polep reklamy provádíme jak v interiéru, tak i vnějšku provozovny, ať už se jedná o interiérové prvky, cedule, či výlohy. Naše polepy nejen zkrášlí vaše prostory, ale také zlepší jejich funkčnost a přitažlivost pro zákazníky.
                        </p>
                    </div>

                    <div class="row">
                        <h3>Polepy oken</h3>
                    </div>
                    <div class="row">
                        <p>
                        Chraňte svůj interiér, zvyšte bezpečnost a užijte si maximální soukromí s našimi špičkovými okenními fóliemi. Nabízíme širokou škálu vysoce kvalitních fólií pro různé potřeby – od protislunečních, bezpečnostních, tepelně izolačních, privátních až po inteligentní samozatmavovací varianty.
                        </p>
                        <p>
                        Všechny naše fólie jsou certifikované a splňují přísné bezpečnostní normy. Bezpečnostní fólie jsou navíc schváleny a uznávány pojišťovnami, což může pomoci splnit podmínky pro pojištění vaší nemovitosti.
                        </p>
                        <p>
                        Fólie nevyžadují žádnou speciální údržbu, omyvatelné jsou běžnými prostředky, nejdříve však až po 30 dnech po montáži.
                        </p>
                    </div>
                    <div class="row">
                        <a href="/sluzby/interiery#okenni-folie" id="href-okenni-folie">
                            Podívejte se na nabídku okenních fólií
                        </a>
                    </div>
                    <?php require "../assets/services_button.php"; ?>

                    <div class="row scroll-margin">
                        <h4 id="okenni-folie" class="scroll-margin">Naše nabídka okenních fólií:</h4>
                        <div class="col-lg-6 col-12 p-lg-3">
                            <span class="block-header">Protisluneční fólie</span>
                            <br>
                            <p>
                            Už žádné přehřívání interiéru. Protisluneční fólie účinně odrážejí sluneční záření a snižují teplotu v místnosti, čímž přispívají ke komfortnímu klimatu a úspoře nákladů na klimatizaci.
                            </p>
                            <ul>
                                <li>Chrání nábytek a interiérové vybavení před vyblednutím</li>
                                <li>působí jako pasivní klimatizace</li>
                                <li>snižují průchod sluneční energie a přehřívání místností</li>
                                <li>zabraňují přímému oslnění, sluneční paprsky příjemně rozptyluje</li>
                                <li>vylepšují design oken i celé budovy</li>
                                <li>snižuji riziko poranění střepy při rozbití skla</li>
                                <li>zadržují 99 % škodlivého UV záření</li>
                                <li>zpříjemňují pobyt v prosluněné místnosti</li>
                                <li>jsou dlouhodobě barevně stabilní</li>
                                <li>zadrží až 80 % sluneční energie</li>
                                <li>tvrzená protioděrová vrstva, odolává oděru a škrábancům</li>
                                <li>atest zdravotní nezávadnosti pro použití v interiéru včetně potravinářství</li>
                                <li>běžná údržba</li>

                            </ul>
                        </div>
                        <div class="col-lg-6 col-12 p-lg-3">
                            <span class="block-header">Bezpečnostní fólie</span>
                            <br>
                            <p>
                            Zvýšená ochrana proti rozbití skla a neoprávněnému vniknutí. Bezpečnostní fólie zpevňují sklo a zabraňují jeho roztříštění, což chrání jak před nehodami, tak před zloději.
                            </p>
                            <p>
                            Jsou zcela nenápadné, a přitom vysoce odolné. Jsou vyrobeny z kvalitních vysoko pevnostních polyesterových materiálů s vysokou čirostí, většinou bezbarvé. Ochranné fólie mohou být i zabarvené, případně pokovené pro kumulaci jejich ochranné a protisluneční funkce.
                            </p>
                            <ul>
                                <li>snižují riziko vykradení i náhodného rozbití skla, po rozbití zůstává sklo neprostupnou překážkou</li>
                                <li>chrání proti zranění rozbitým sklem</li>
                                <li>zabraňují vysypání střepů, v případě rozbití drží skleněnou plochu pohromadě</li>
                                <li>zamezuje prohození předmětů</li>
                                <li>chrání proti účinkům tlakové vlny</li>
                                <li>zadržují 99 % UV záření</li>
                                <li>atestované varianty pro banky, obchody i domácnosti</li>
                                <li>schváleno a uznáváno pojišťovnami – může pomoci splnit podmínky pro pojištění majetku</li>
                                <li>může se aplikovat dodatečně na stávající prosklení, není nutná výměna skel</li>
                                <li>tvrzená protioděrová vrstva, běžná údržba</li>
                                <li>atest zdravotní nezávadnosti pro použití v interiéru včetně potravinářství</li>
                            </ul>
                        </div>
                        <div class="col-lg-6 col-12 p-lg-3">
                            <span class="block-header">Tepelně-izolační fólie</span>
                            <br>
                            <p>
                            Účinné řešení pro snížení tepelných ztrát v zimním období a zlepšení energetické účinnosti budovy. Tepelně-izolační fólie odrážejí teplo zpět do místnosti, čímž pomáhají snížit náklady na vytápění až o 30 % a zároveň plní i z části funkci protisluneční, kdy brání nadměrnému přehřívání interiéru.
                            </p>
                            <ul>
                                <li>snižují tepelné ztráty okny, prakticky nahrazují 3. sklo</li>
                                <li>nejuniverzálnější systém, který nevyžaduje výměnu skel</li>
                                <li>vysoká prostupnost světla, nemění přirozené osvětlení místnosti</li>
                                <li>snížení energetických ztrát v zimě i v létě</li>
                                <li>účinek pasivní klimatizace</li>
                                <li>snižují riziko poranění střepy při rozbití skla</li>
                                <li>zadržují až 99 % škodlivého UV záření</li>
                                <li>tvrzená protioděrová vrstva, běžná údržba</li>
                                <li>atest zdravotní nezávadnosti pro použití v interiéru včetně potravinářství</li>
                            </ul>
                        </div>
                        <div class="col-lg-6 col-12 p-lg-3">
                            <span class="block-header">Privátní a speciální fólie</span>
                            <br>
                            <p>
                            Zajistěte si maximální soukromí doma i v práci. Privátní fólie zabraňují nežádoucím pohledům a zároveň umožňují dostatek přirozeného světla. Na výběr máme spoustu variant od designových, zrcadlových, barevných, matných až po čistě černé.
                            </p>
                            <ul>
                                <li>zajištění částečné nebo úplné neprůhlednosti</li>
                                <li>opravdu široká škála variant s různými vlastnostmi</li>
                                <li>snižuji riziko poranění střepy při rozbití skla</li>
                                <li>tvrzená protioděrová vrstva, běžná údržba</li>
                                <li>atest zdravotní nezávadnosti pro použití v interiéru včetně potravinářství</li>
                                <li>zajištění soukromí v kancelářích, ordinacích nebo i koupelnách</li>
                                <li>dodání nového vzhledu a designu</li>   
                            </ul>
                        </div>
                        <div class="col-12 p-lg-3">
                            <span class="block-header">Speciální fólie – inovativní technologie pro vaše okna</span>
                            <br>
                            <p>
                            Nabízíme možnost i naprosté inovace prostor s fóliemi i s unikátními vlastnostmi, které předčí Vaše očekávání.
                            </p>
                            <ul>
                                <li>Data Jammer – polarizační fólie</li>
                                <li>Díky této fólii zamezíte pohledům na obrazovky.<br/>Tato speciální polarizační fólie ztmaví jakoukoli obrazovku (TV, monitor, tablet) při pohledu zvenčí a přitom zachová přirozený vhled skrze okno.</li>
                                <li>E-Film – inteligentní fotochromatická fólie
                                Revoluční samozatmavovací fólie, která se dle Vaší potřeby přepíná z čiré na mléčnou. Díky inovativní technologii, je tato fólie jen jedna z mála na trhu a vyžaduje speciální podmínky pro instalaci, ale výsledek opravdu stojí za to.</li>
                            </ul>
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