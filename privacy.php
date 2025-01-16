<!DOCTYPE html>
<html lang="cs-cz">

    <?php // head
    $head_data = [
        "title" => "Ochrana osobních údajů a cookie – KarMa car",
        "description" => "",
        "styles" => ["style.css", "style-privacy.css"],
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
                <section id="privacy-policy">
                    <h1>Ochrana osobních údajů</h1>
                    <p>Tento dokument popisuje zásady ochrany osobních údajů a informace o tom, kdo je zpracovává.</p>
                    <h2>Údaje sbírá:</h2>
                    <span>Jméno: Karim Nemrah</span>
                    <span>IČO: 221 08 432</span>
                    <span>Adresa: Štúrova 22/11, Olomouc, Nedvězí 779 00</span>
                    <span>Email: info@karmacar.cz</span>
                    <h2>Zpracování údajů:</h2>
                    <p>Vaše osobní údaje jsou zpracovávány osobou:</p>
                    <span>Jméno: Karim Nemrah</span>
                    <span>IČO: 221 08 432</span>
                    <span>Adresa: Štúrova 22/11, Olomouc, Nedvězí 779 00</span>
                    <span>Email: info@karmacar.cz</span>
                    <h2>Jaké údaje sbíráme a proč:</h2>
                    <p>Sbíráme jméno, email a telefonní číslo prostřednictvím poptávkového formuláře za účelem komunikace se zákazníkem a vyřízení objednávek. Tyto informace uchováváme po dobu 2 let.</p>
                    <p>Pro vystavení a uchování daňových dokladů sbíráme jméno, název firmy, fakturační adresu, IČO a DIČ. Doba, po kterou uchováváme tyto údaje je stanovena zákonem.</p>
                    <h2>Vaše práva:</h2>
                    <p>Vaším právem je se dotázat, jak jsou vaše údaje zpracovávány, jaké údaje o vás uchováváme a jak dlouho. Můžete požádat o jejich vymazání.</p>
                    <div id="cookie"></div>
                    <p>Pro uplatnění těchto práv nás kontaktujte na emailu: info@karmacar.cz</p>
                </section>
                <section id="cookie-files">
                    <h1>Soubory cookie</h1>
                    <p>Tento web používá soubory cookie, které jsou malé textové soubory uložené ve vašem zařízení, aby zlepšily uživatelský zážitek a poskytly nám důležité informace pro analýzu návštěvnosti a chování uživatelů.</p>
                    <h2>Co jsou soubory cookie?</h2>
                    <p>Cookie je malý textový soubor, který webová stránka ukládá do vašeho počítače nebo mobilního zařízení při návštěvě webu. Tyto soubory umožňují webu si na určitou dobu zapamatovat vaše preference, jako jsou jazyk, velikost písma a další nastavení, takže je nemusíte znovu zadávat při každé návštěvě nebo procházení stránek.</p>
                    <h2>Jaké soubory cookie používáme?</h2>
                    <p><b>Technické cookies:</b> Tyto cookies jsou nezbytné pro správné fungování webu a umožňují vám pohybovat se po stránkách a využívat základní funkce.</p>
                    <p><b>Analytické cookies:</b> Tyto cookies nám pomáhají pochopit, jakým způsobem návštěvníci používají náš web. Shromažďujeme informace, jako jsou navštívené stránky, délka návštěvy a zdroje návštěvnosti. Tyto informace nám pomáhají vylepšovat naše služby a obsah.</p>
                    <p>Na tomto webu používáme Google Analytics, což je analytická služba poskytovaná společností Google Inc. Google Analytics používá soubory cookie ke shromažďování anonymních informací o tom, jak návštěvníci používají náš web. Tyto informace nám pomáhají pochopit, jak uživatelé náš web používají, a zlepšit jeho fungování.</p>
                    <h2>Jak Google Analytics funguje?</h2>
                    <p>Google Analytics shromažďuje informace jako například počet návštěvníků webu, odkud návštěvníci přicházejí a které stránky navštěvují. Tyto informace jsou anonymní a slouží pouze k analýze a zlepšení webu.</p>
                    <h2>Jak můžete kontrolovat cookies?</h2>
                    <p>Většina webových prohlížečů umožňuje kontrolovat soubory cookie prostřednictvím nastavení prohlížeče. Můžete nastavit svůj prohlížeč tak, aby odmítal soubory cookie nebo aby vás upozornil, když jsou soubory cookie odesílány do vašeho zařízení. Pokud však zakážete používání souborů cookie, některé části webu nemusí fungovat správně.</p>
                    <h2>Jak dlouho jsou cookies uloženy?</h2>
                    <p>Soubory cookie jsou ukládány po dobu, která je potřebná k účelu, pro který byly vytvořeny. Soubory cookie používané Google Analytics mají životnost až 2 roky, pokud je ručně neodstraníte ze svého prohlížeče.</p>
                </section>
            </article>

            <?php // footer
            require_once "./assets/footer.php"; 
            ?>
        </main>
    </body>
    <?php require_once "./assets/privacy-window.php"; ?>
</html>