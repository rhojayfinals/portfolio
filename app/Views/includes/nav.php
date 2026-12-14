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
            <a href="#home" class="active">Home</a>
            <a href="#skills">Skills</a>
            <a href="#achievement">Achievement</a>
            <a href="#contact">Contact</a>
            <a href="#favorites">Favorites</a>
            <a href="#about">About</a>
        </nav>
    </div>
</header>
