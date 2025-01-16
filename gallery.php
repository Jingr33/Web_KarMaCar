<!DOCTYPE html>
<html lang="cs-cz">

    <?php // head
    $head_data = [
        "title" => "Galerie – KarMa car",
        "description" => "",
        "styles" => ["style.css", "style-gallery.css"],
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
                    "src" => "./materials/dark-car2.png",
                    "alt" => "test",
                    "header" => "Galerie",
                    "text" => "lorem lorem lorem lorem lorem lorem lorem lorem lorem",
                ];
                require_once "./assets/page-header.php";
                ?>
                <section id="gallery">
                    <h2>Nadpis 1</h2>
                    <div class="subgallery">
                        <a class="gallery-item" href="./materials/car1.jpg" data-fancybox="gallery">
                            <div><img src="./materials/car1-small.png" alt="test-car" /></div>
                        </a>
                        <a class="gallery-item" href="./materials/car2.jpg" data-fancybox="gallery">
                            <div><img src="./materials/car2-small.png" alt="test-car" /></div>
                        </a>
                        <a class="gallery-item" href="./materials/car3.webp" data-fancybox="gallery">
                            <div><img src="./materials/car3-small.png" alt="test-car" /></div>
                        </a>
                        <a class="gallery-item" href="./materials/car1.jpg" data-fancybox="gallery">
                            <div><img src="./materials/car1-small.png" alt="test-car" /></div>
                        </a>
                        <a class="gallery-item" href="./materials/car2.jpg" data-fancybox="gallery">
                            <div><img src="./materials/car2-small.png" alt="test-car" /></div>
                        </a>
                        <a class="gallery-item" href="./materials/car3.webp" data-fancybox="gallery">
                            <div><img src="./materials/car3-small.png" alt="test-car" /></div>
                        </a>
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
