<section class="sec" id="about">
    <div class="head"><h2>About <span class="hl">me</span></h2><p class="note"><?= esc($p->text['aboutNote']) ?></p></div>

    <h3 class="sub">Who I Am</h3>
    <div class="prose">
        <?php foreach ($p->text['about'] as $paragraph) { ?>
            <p><?= esc($paragraph) ?></p>
        <?php } ?>
    </div>
    <p class="quote"><?= esc($p->text['identity']) ?></p>

    <h3 class="sub">Educational Background</h3>
    <div class="tl">
        <?php foreach ($p->education as $edu) { ?>
            <div class="card">
                <span class="tag"><?= esc($edu['years']) ?></span>
                <h3 style="margin-top:8px"><?= esc($edu['level']) ?></h3>
                <?= $edu['title'] !== '' ? '<p><strong>' . esc($edu['title']) . '</strong></p>' : '' ?>
                <p><?= esc($edu['school']) ?></p>
                <?= $edu['note'] !== '' ? '<p>' . esc($edu['note']) . '</p>' : '' ?>
            </div>
        <?php } ?>
    </div>

    <?php $extra = $p->extra ?? []; ?>
    <?= isset($extra['family']) ? '<h3 class="sub">Family</h3>' : '' ?>
    <div class="grid">
        <?php foreach ($extra['family'] ?? [] as $member) { ?>
            <div class="card"><span class="tag"><?= esc($member['relation']) ?></span><h3 style="margin-top:8px"><?= esc($member['name']) ?></h3></div>
        <?php } ?>
    </div>
    <?= isset($extra['values']) ? '<h3 class="sub">Personality and Values</h3><p>' . esc($extra['values']) . '</p>' : '' ?>
    <?= isset($extra['motto']) ? '<h3 class="sub">Personal Motto</h3><p class="quote">' . esc($extra['motto']) . '</p>' : '' ?>

    <div class="two">
        <div>
            <h3 class="sub">Leadership Background</h3>
            <ul>
                <?php foreach ($p->leadList as $item) { ?>
                    <li><?= esc($item) ?></li>
                <?php } ?>
            </ul>
        </div>
        <div>
            <h3 class="sub">Future Goals</h3>
            <ul>
                <?php foreach ($p->goals as $goal) { ?>
                    <li><?= esc($goal) ?></li>
                <?php } ?>
            </ul>
        </div>
    </div>
</section>
