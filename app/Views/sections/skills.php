<section class="sec" id="skills">
    <div class="head"><h2>What I <span class="hl">can do</span></h2><p class="note"><?= esc($p->text['skillsNote']) ?></p></div>
    <div class="grid">
        <?php foreach ($p->skills as $category) { ?>
            <div class="card">
                <div class="ico" aria-hidden="true"><?= esc($category['icon']) ?></div>
                <h3><?= esc($category['title']) ?></h3>
                <?= $category['label'] !== '' ? '<span class="tag">' . esc($category['label']) . '</span>' : '' ?>
                <ul style="margin-top:12px">
                    <?php foreach ($category['items'] as $item) { ?>
                        <li><?= esc($item) ?></li>
                    <?php } ?>
                </ul>
            </div>
        <?php } ?>
    </div>
</section>
