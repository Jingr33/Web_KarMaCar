<!DOCTYPE html>
<html lang="cs-cz">

    <?php // head
    $head_data = [
        "title" => "O nás – KarMa car",
        "description" => "",
        "styles" => ["style.css", "style-about_us.css"],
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
                    "alt" => "O nás - úvodní obrázek",
                    "header" => "O nás",
                    "text" => "Jsme vášniví milovníci aut a naše práce je pro nás nejen zaměstnáním, ale i životním koníčkem.
",
                ];
                require_once "./assets/page-header.php";
                ?>

                <section class="container row" id="about_us_content">
                    <div class="col col-lg order-1 order-lg-0">
                        <p>
                            Jsme mladý pár, který v roce 2024 spojil lásku k automobilům a moderním technologiím, abychom přinášeli radost z vašich vozů. Od samého začátku se naše firma zaměřuje na poskytování kvalitních služeb, které zlepší vzhled a ochrání vaše auto, a to vše s přátelským přístupem, na který se můžete spolehnout.
                        </p>
                        <p>
                            Jsme hrdí, že kromě tradičních metod nabízíme také tvorbu grafických návrhů za pomoci nástrojů umělé inteligence. Tato inovativní technologie nám umožňuje vytvářet jedinečné a precizní designy, které zaručí, že vaše vozidlo bude opravdu vynikat.
                        </p>
                        <p>
                            Zakládáme si na osobním přístupu a věříme, že každý zákazník si zaslouží individuální pozornost. Díky našim dlouholetým zkušenostem a lásce k tomu, co děláme, můžeme zaručit, že vaše auto bude v těch nejlepších rukou.
                        </p>
                        <p>
                            Děkujeme vám za důvěru a těšíme se, že se stanete součástí naší automobilové rodiny.
                        </p>
                    </div>
                    <div class="col-12 col-lg-auto">
                        <img src="./pictures//about_us.png" alt="Majitelé firmy">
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