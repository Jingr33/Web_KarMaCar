<!DOCTYPE html>
<html lang="cs-cz">

    <?php // head
    $head_data = [
        "title" => "Stránka nenalezena – KarMa car",
        "description" => "",
        "styles" => ["style.css", "style-error-page.css"],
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
                <div class="gap"></div>
                <h1>404</h1>
                <h3>Stránka nenalezena</h3>
                <p>Zdá se, že tato stránka na našem webu není dostupná. Můžete ale bez obav procházet naše stránky i nadále.</p>
            </article>

            <?php // footer
            require_once "./assets/footer.php"; 
            ?>
        </main>
    </body>
    <?php require_once "./assets/privacy-window.php"; ?>
</html>