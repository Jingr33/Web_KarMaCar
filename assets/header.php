<?php extract($header_data) ?>

<header>
    <div class="container-fluid <?= $nav_bg_class ?>" id="nav">
        <a id="nav-logo" href="domu">
            <h2>KarMa</h2>
            <h4>car</h4>
        </a>
        <div id="nav-dropdown">
            <div class="d-flex" id="dropdown-menu">
                <button class="btn dropdown" type="button" role="button" id="dropdown-button" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <div id="drpdwn-button">
                        <img src="./pictures/drpdwn-icon.png" alt="test" />
                    </div>
                </button>
                <ul class="dropdown-menu" aria-labelledby="dropdown-button">
                    <li class="dropdown-item active"><a href="domu">Domů</a></li>
                    <li class="dropdown-item"><a href="onas">O nás</a></li>
                    <li class="dropdown-item"><a href="sluzby">Služby</a></li>
                    <li class="dropdown-item"><a href="cenik">Ceník</a></li>
                    <li class="dropdown-item"><a href="kontakty">Kontakty</a></li>
                </ul>
            </div>
        </div>
        <nav>
            <ul class="navbar">
                <li class="active"><a href="domu">Domů</a></li>
                <li><a href="onas">O nás</a></li>
                <li>
                    <div class="d-flex" id="dropdown-menu">
                        <a href="sluzby" class="btn dropdown-toggle" type="button" role="button" id="services-dropdown" aria-haspopup="true" aria-expanded="false">Služby</a>
                        <ul class="dropdown-menu" aria-labelledby="services-dropdown">
                            <li class="dropdown-item"><a href="sluzby#autoskla-svetla">Tónování autoskel a světel</a></li>
                            <li class="dropdown-item"><a href="sluzby#designove-polepy">Designové polepy</a></li>
                            <li class="dropdown-item"><a href="sluzby#dechrom">Dechrom</a></li>
                            <li class="dropdown-item"><a href="sluzby#reklamni-polepy">Reklamní polepy</a></li>
                            <li class="dropdown-item"><a href="sluzby#polep-interieru">Polep interiéru</a></li>
                            <li class="dropdown-item"><a href="sluzby#domacnosti-provozovny">Polep domácností a provozoven</a></li>
                        </ul>
                    </div>
                </li>
                <li><a href="cenik">Ceník</a></li>
                <li><a href="kontakty">Kontakty</a></li>
            </ul>
        </nav>
    </div>
</header>

<?php if ($nav_bg_class == "landing-nav"): ?>
<script>
    <?php require_once "./js/navScrollOffset.js"; ?>
</script>
<?php endif; ?>