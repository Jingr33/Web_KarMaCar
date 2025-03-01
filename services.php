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

                <section id="services-signpost" class="container">
                    <div class="row">
                        <div class="col-auto col-md-6">
                            <div class="img-border">
                                <a href="/sluzby/vozidla">
                                    <h2>Vozidla</h2>
                                    <img src="./pictures/signpost_vehicles.png" alt="Služby vozidla – ikona">
                                </a>
                            </div>
                        </div>
                        <div class="col-auto col-md-6">
                            <div class="img-border">
                                <a href="/sluzby/interiery">
                                    <h2>Domácnosti a provozovny</h2>
                                    <img src="./pictures/signpost_interiors.png" alt="Služby interiéry – ikona">
                                </a>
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

<?php unset($header1, $p, $header2, $block_headers, $block_texts); ?>