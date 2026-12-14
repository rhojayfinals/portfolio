<section class="sec" id="achievement">
    <div class="head"><h2>My <span class="hl">achievements</span></h2><p class="note"><?= esc($p->text['achNote']) ?></p></div>

    <h3 class="sub">Academic Awards</h3>
    <div class="grid">
        <?php foreach ($p->awards as $award) { ?>
            <details class="card">
                <summary><span class="tag">Academic Award</span><span><?= esc($award['title']) ?></span></summary>
                <div class="more">
                    <p>School year: <?= esc($award['sy']) ?></p>
                    <?= img_slot($award['img'], 'Certificate: ' . $award['title']) ?>
                </div>
            </details>
        <?php } ?>
    </div>

    <h3 class="sub">Certificates and Trainings</h3>
    <div class="grid">
        <?php foreach ($p->certificates as $cert) { ?>
            <details class="card">
                <summary><span class="tag"><?= esc($cert['type']) ?></span><span><?= esc($cert['title']) ?></span></summary>
                <div class="more">
                    <p><strong><?= esc($cert['issuer']) ?></strong><br><?= esc($cert['date']) ?></p>
                    <p><?= esc($cert['text']) ?></p>
                    <?= img_slot($cert['img'], 'Certificate: ' . $cert['title'], 'cert') ?>
                </div>
            </details>
        <?php } ?>
    </div>

    <h3 class="sub">Student Leadership</h3>
    <div class="grid">
        <?php foreach ($p->leadership as $item) { ?>
            <details class="card">
                <summary><span><?= esc($item['title']) ?></span></summary>
                <div class="more"><p><?= esc($item['text']) ?></p><?= img_slot($item['img'], $item['title']) ?></div>
            </details>
        <?php } ?>
    </div>

    <h3 class="sub">Academic Research</h3>
    <div class="grid">
        <?php foreach ($p->research as $item) { ?>
            <details class="card">
                <summary><span><?= esc($item['title']) ?></span></summary>
                <div class="more"><p><?= esc($item['text']) ?></p><?= img_slot($item['img'], $item['title']) ?></div>
            </details>
        <?php } ?>
    </div>

    <h3 class="sub">Academic and Technical Projects</h3>
    <div class="grid">
        <?php foreach ($p->projects as $project) { ?>
            <details class="card">
                <summary><span class="tag"><?= esc($project['status']) ?></span><span><?= esc($project['title']) ?></span></summary>
                <div class="more">
                    <p><?= esc($project['text']) ?></p>
                    <?= img_slot($project['img'], $project['title']) ?>
                    <div><a class="btn alt" href="<?= esc($project['repo'] !== '' ? $project['repo'] : github_url($p->profile['socials']), 'attr') ?>" target="_blank" rel="noopener noreferrer"><?= $project['repo'] !== '' ? 'View on GitHub' : 'GitHub Profile' ?></a></div>
                </div>
            </details>
        <?php } ?>
    </div>

    <h3 class="sub">Organizational Activities</h3>
    <div class="grid">
        <?php foreach ($p->orgs as $org) { ?>
            <div class="card"><h3><?= esc($org) ?></h3></div>
        <?php } ?>
    </div>
</section>
