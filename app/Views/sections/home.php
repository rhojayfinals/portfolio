<section class="sec hero" id="home">
    <div>
        <span class="badge"><?= esc($p->text['badge']) ?></span>
        <h1><?= esc($p->text['headline']) ?></h1>
        <p class="tagline"><strong><?= esc($p->text['tagline']) ?></strong><br><?= esc($p->text['sub']) ?></p>
        <p><?= esc($p->text['intro']) ?></p>
        <p class="interest"><?= esc($p->text['interests']) ?></p>
        <div class="actions">
            <a class="btn" href="#skills">View Skills</a>
            <a class="btn alt" href="#achievement">Achievements</a>
            <a class="btn alt" href="#contact">Contact Me</a>
        </div>
        <div class="soc">
            <?php foreach ($p->profile['socials'] as $social) { ?>
                <a href="<?= esc($social['url'], 'attr') ?>" target="_blank" rel="noopener noreferrer" aria-label="<?= esc($social['name'], 'attr') ?>" title="<?= esc($social['name'], 'attr') ?>"><?= esc($social['short']) ?></a>
            <?php } ?>
        </div>
    </div>
    <div class="photo">
        <span>Add your photo:<br><?= esc($p->profile['photo']) ?></span>
        <img src="<?= esc(base_url($p->profile['photo']), 'attr') ?>" alt="Portrait of <?= esc($p->profile['displayName'], 'attr') ?>" onerror="this.remove()">
    </div>
</section>
