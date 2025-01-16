<?php extract($service_data) ?>

<div id="<?=$id?>" class="row scroll-margin">
    <h2><?=$header1?></h2>
    <div class="row">
        <?php foreach($p as $paragraph): ?>
            <div class="row">
                <p>
                    <?=$paragraph?>
                </p>
            </div>
        <?php endforeach; ?>

        <?php if (isset($header2) and $header2 != ""): ?>
            <div class="row">
                <h3><?=$header2?></h3>
            </div>
        <?php endif; ?>

        <?php if (isset($block_headers) and count($block_headers) != 0): ?>
            <div class="row">
                <?php for($i = 0; $i < count($block_headers); $i++): ?>
                    <div class="col-12 col-lg-6">
                        <p>
                            <span class="block-header"><?=$block_headers[$i]?>:</span>
                            <?=$block_texts[$i]?>
                        </p>
                    </div>
                <?php endfor; ?>
            </div>
        <?php endif; ?>
    </div>
</div>