<?php extract($price_list_data) ?>

<div class="row sec-content">
    <?php for($i = 0; $i < count($content); $i++): ?>
        <div class="price-block col-12 col-lg-6">
            <?php if($header != [] and isset($header)): ?>
            <h3><?=$header[$i]?></h3>
            <?php endif ?>

            <?php foreach($content[$i] as $item => $price): ?>
                <div class="row price-item">
                    <div class="col-8">
                        <p class="align_left"><?=$item?></p>
                    </div>
                    <div class="col-4">
                        <p class="bold-text align-right"><?=$price?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    <?php endfor; ?>
</div>

<div class="col-12">
    <div class="sec-content">
        <?php if($additional_text != [] and isset($additional_text)): ?>
            <?php foreach($additional_text as $one_add): ?>
                <div class="row">
                    <p class="italic_text gray_text">
                        <?=$one_add?>
                    </p>
                </div>
            <?php endforeach; ?>
        <?php endif ?>
    </div>
</div>
