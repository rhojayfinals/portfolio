<section class="sec" id="favorites">
    <div class="head"><h2>My <span class="hl">favorites</span></h2><p class="note"><?= esc($p->text['favNote']) ?></p></div>
    <div class="grid">
        <?php foreach ($p->favorites as $fav) { ?>
            <div class="card">
                <?= img_slot($fav['img'], $fav['title']) ?>
                <h3 style="margin-top:14px"><?= esc($fav['title']) ?></h3>
                <p style="margin:0;font-size:15px"><?= esc($fav['text']) ?></p>
            </div>
        <?php } ?>
    </div>
</section>
