<?php $base = $navBase ?? ''; $page = $page ?? 'portfolio'; ?>
<header class="site-header" id="header">
    <div class="bar">
        <details class="who" id="who">
            <summary>
                <span class="cap">Portfolio of</span>
                <span class="name"><?= esc($p->profile['displayName']) ?></span>
            </summary>
            <ul class="who-menu">
                <?php foreach ($switch as $person) { ?>
                    <li><a href="<?= esc(base_url('portfolio/' . $person['slug']), 'attr') ?>"<?= $person['slug'] === $slug ? ' aria-current="page"' : '' ?>><?= esc($person['name']) ?></a></li>
                <?php } ?>
            </ul>
        </details>
        <button class="menu-btn" id="menuBtn" aria-expanded="false" aria-controls="nav">Menu</button>
        <nav class="nav" id="nav" aria-label="Main navigation">
            <a href="<?= esc($base, 'attr') ?>#home"<?= $page === 'portfolio' ? ' class="active"' : '' ?>>Home</a>
            <a href="<?= esc($base, 'attr') ?>#skills">Skills</a>
            <a href="<?= esc($base, 'attr') ?>#achievement">Achievement</a>
            <a href="<?= esc($base, 'attr') ?>#contact">Contact</a>
            <a href="<?= esc($base, 'attr') ?>#favorites">Favorites</a>
            <a href="<?= esc($base, 'attr') ?>#about">About</a>
            <a href="<?= esc(base_url('school'), 'attr') ?>"<?= $page === 'school' ? ' class="active" aria-current="page"' : '' ?>>Our School</a>
        </nav>
    </div>
</header>
