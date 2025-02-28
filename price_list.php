<!DOCTYPE html>
<html lang="cs-cz">

    <?php // head
    $head_data = [
        "title" => "Ceník – KarMa car",
        "description" => "",
        "styles" => ["style.css", "style-price_list.css"],
        "link" => ['<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@fancyapps/fancybox@3.5.7/dist/jquery.fancybox.min.css" />']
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
                    "src" => "./pictures/top_img_bg.jpg",
                    "alt" => "Ceník - úvodní obrázek",
                    "header" => "Ceník",
                    "text" => "",
                ];
                require_once "./assets/page-header.php";
                ?>

                <?php
                    // tónování autoskel
                    $glass_tinting_back = [
                        "Hatchback 3 dveř." => "2&nbsp;800 Kč",
                        "Hatchback 5 dveř." => "2&nbsp;900 Kč",
                        "Coupe" => "3&nbsp;000 Kč",
                        "Sedan" => "3&nbsp;200 Kč",
                        "Limuzína" => "3&nbsp;300 Kč",
                        "Kombi" => "3&nbsp;500 Kč",
                        "SUV" => "3&nbsp;800 Kč",
                        "MPV" => "4&nbsp;000 Kč",
                        "VAN" => "4&nbsp;400 Kč",
                    ];
                    $glass_tinting_others = [
                        "Stínící pruh na čelní okno (s atestem)" => "od 750 Kč",
                        "Přední okna" => "od&nbsp;1 500 Kč",
                        "Světlomety" => "2ks od 1&nbsp;500 Kč",
                        "Demontáž folie" => "od 800 Kč",
                    ];
                    $vehicle_stickers = [
                        "Kapota" => "od 3&nbsp;500 Kč",
                        "Střecha" => "od 4&nbsp;000 Kč",
                        "Nárazník" => "od 7&nbsp;500 Kč",
                        "Zrcátka" => "2ks od 2&nbsp;000 Kč",
                        "Sloupky" => "od 1&nbsp;000 Kč",
                        "Boky vozu" => "od 8&nbsp;000 Kč",
                        "Dechrom" => "od 4&nbsp;000 Kč",
                        "Individuální přání" => "cena dohodou",
                    ];
                    $add_stickers_pers_car = [
                        "XS (nápis dveře nebo zadní část vozu)" => "od 2&nbsp;000 Kč",
                        "S (nápis dveře včetně zadní části vozu)" => "od 2&nbsp;500 Kč",
                        "M (nápis/logo dveře a kapota)" => "od 3&nbsp;500 Kč",
                        "L (nápis/logo dveře, kapota, zadní část vozu)" => "od 4&nbsp;000 Kč",
                        "XL (kapota, zadní část vozu a bok vozu)" => "od 4&nbsp;500 Kč",
                        "XXL (kapota, zadní část vozu a bok vozu včetně prahů)" => "od 6&nbsp;000 Kč",
                    ];
                    $add_stickers_delivery_car = [
                        "XS (nápis dveře nebo zadní část vozu)" => "od 2&nbsp;200 Kč",
                        "S (nápis dveře včetně zadní části vozu)" => "od 2&nbsp;800 Kč",
                        "M (nápis/logo dveře a kapota)" => "od 4&nbsp;000 Kč",
                        "L (nápis/logo dveře, kapota, zadní část vozu)" => "od 4&nbsp;500 Kč",
                        "XL (kapota, zadní část vozu a bok vozu)" => "od 8&nbsp;000 Kč",
                        "XXL (kapota, zadní část vozu a bok vozu včetně prahů)" => "od 10&nbsp;000 Kč",
                    ];
                    $interior_sticker = [
                        "Dechrom a jednotlivé části" => "od 1&nbsp;500 Kč",
                        "Polep s potiskem" => "od 2&nbsp;000 Kč",
                        "Alcantara" => "od 3&nbsp;000 Kč",
                    ];
                    $households = [
                        "Okenní folie" => "Cena na dotaz",
                        "Reklamní polep" => "Cena na dotaz",
                        "Nábytek" => "Cena na dotaz",
                    ];
                ?>

                <section id="price-list">

                <div class="row">
                    <h2>Reklamní polepy</h2>
                    <?php
                    $price_list_data = [
                        "header" => ["Polep na osobní vozidlo", "Polep na dodávku"],
                        "content" => [$add_stickers_pers_car, $add_stickers_delivery_car],
                        "additional_text" => ["Grafické práce 500 Kč/hod.", "<i>V případě polepu více vozidel individuální (množstevní) sleva.", "Ceny jsou uvedeny včetně DPH.</i>"], 
                    ];
                    require "./assets/price_list_structure.php"
                    ?>
                </div>

                <div class="row">
                    <h2>Polepy vozidel</h2>
                    <?php
                    $price_list_data = [
                        "header" => [],
                        "content" => [$vehicle_stickers],
                        "additional_text" => ["Grafický UV potisk za příplatek."], 
                    ];
                    require "./assets/price_list_structure.php"
                    ?>
                </div>

                <div class="row">
                    <h2>Polep interiéru vozidla</h2>
                    <?php
                    $price_list_data = [
                        "header" => [],
                        "content" => [$interior_sticker],
                        "additional_text" => [],
                    ];
                    require "./assets/price_list_structure.php"
                    ?>
                </div>

                <div class="row">
                    <h2>Tonování autoskel</h2>
                    <?php
                    $price_list_data = [
                        "header" => ["Zadní část vozu", "Dále nabízíme"],
                        "content" => [$glass_tinting_back, $glass_tinting_others],
                        "additional_text" => ["<i>Zadní částí vozu se rozumí tónování autoskel od B sloupku dozadu včetně pátých dveří (bez předních bočních oken a čelního skla).</i>", "Veškeré tónování autoskel je provedeno s atestem dle platných vyhlášek.", "Keramické prémiové fólie jsou za příplatek."], 
                    ];
                    require "./assets/price_list_structure.php"
                    ?>
                </div>

                <div class="row">
                    <h2>Polep domácností a provozoven</h2>
                    <?php
                    $price_list_data = [
                        "header" => [],
                        "content" => [$households],
                        "additional_text" => [],
                    ];
                    require "./assets/price_list_structure.php"
                    ?>
                </div>

                </section>
            </article>

            <?php // footer
            require_once "./assets/footer.php"; 
            ?>
        </main>
        <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
        <script src="https://cdn.jsdelivr.net/npm/@fancyapps/fancybox@3.5.7/dist/jquery.fancybox.min.js"></script>
        <script src="./js/init-fancybox.js"></script>
    </body>
    <?php require_once "./assets/privacy-window.php"; ?>
</html>
