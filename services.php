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

            </article>

            <?php // footer
            require_once "./assets/footer.php"; 
            ?>
        </main>
    </body>
    <?php require_once "./assets/privacy-window.php"; ?>
</html>

<?php unset($header1, $p, $header2, $block_headers, $block_texts); ?>