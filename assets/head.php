<?php extract($head_data) ?>

<head>
    <meta charset="utf-8" />
    <meta name="robots" content="index, follow" />
    <meta name="google-site-verification" content="5CC_b3MqRHSmjrXQ00YHn7N3omc32ina8oLVfL4uUoI" />
    <meta name="seznam-wmt" content="1fZru5QhJlTGvQKUN4GDgsvGcd7s5n4S" />
    <?php if (!empty($description)): ?>
    <meta name="description" content="<?= $description ?>" />
    <?php endif; ?>
    <meta name="author" content="Jiří Ingr" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />

    <meta property="og:title" content="KarMa Car | Car Design Studio" />
    <meta property="og:description" content="Vytvořte si s námi jedinečný vzhled Vašeho vozidla nebo motorky pomocí našich barevných folií nebo polepů s vlastním designem. " />
    <meta property="og:image" content="https://karmacar.cz/pictures/og_tag.jpg" />
    <meta property="og:url" content="https://karmacar.cz" />
    <meta property="og:type" content="website" />

    <!-- <base href="localhost/"> -->

    <meta name="twitter:card" content="summary_large_image">
    <meta property="twitter:domain" content="karmacar.cz">
    <meta property="twitter:url" content="https://karmacar.cz">
    <meta name="twitter:title" content="KarMa Car | Car Design Studio">
    <meta name="twitter:description" content="Vytvořte si s námi jedinečný vzhled Vašeho vozidla nebo motorky pomocí našich barevných folií nebo polepů s vlastním designem.">
    <meta name="twitter:image" content="https://karmacar.cz/pictures/og_tag.jpg">
    
    <!-- <?php 
    $basePath = str_replace($_SERVER['DOCUMENT_ROOT'], '', __DIR__);
    ?>
    <base href="<?= $basePath ?>/">
    <?php foreach ($styles as $one_style): ?> -->
        <link rel="stylesheet" href="/karmacar/style/<?=$one_style?>" type="text/css" />
    <?php endforeach; ?>
    <?php 
    if (isset($link)) {
        foreach ($link as $one_link) {
            echo $one_link;
        }
    }
    ?>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">        
    <link rel="shortcut icon" href="./pictures/shortcut.png" />

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-MrcW6ZMFYlzcLA8Nl+NtUVF0sA7MsXsP1UyJoMp4YLEuNSfAP+JcXn/tWtIaxVXM" crossorigin="anonymous"></script>

    <title><?= $title ?></title>
</head>