<?php extract($page_header_data) ?>

<?php
$darkering = "";
if (isset($dark_bg) and $dark_bg == true):
    $darkering = "darkering";
endif;
?>

<section id="page-header" class="<?=$darkering?>">
    <img src="<?=$src?>" alt="<?=$alt?>" />
    <div class="overlay">
        <h1><?=$header?></h1>
        <p class="only-wide"><?=$text?></p>
    </div>
</section>
<section id="page-description" class="only-thin">
    <p><?=$text?></p>
</section>