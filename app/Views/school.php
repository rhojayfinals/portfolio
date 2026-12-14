<!DOCTYPE html>
<html lang="en">
<?= $this->include('includes/header') ?>

<body>
    <a class="skip" href="#school">Skip to content</a>

    <?= $this->include('includes/nav') ?>

    <main>
        <section class="sec" id="school">
            <div class="head"><h2>Our <span class="hl">school</span></h2><p class="note"><?= esc($school->note) ?></p></div>

            <h3 class="sub"><?= esc($school->name) ?></h3>

            <h3 class="sub">Vision</h3>
            <div class="card"><p style="margin:0"><?= esc($school->vision) ?></p></div>

            <h3 class="sub">Mission</h3>
            <p><?= esc($school->missionIntro) ?></p>
            <div class="grid">
                <?php foreach ($school->missions as $index => $mission) { ?>
                    <div class="card"><span class="tag">Mission <?= $index + 1 ?></span><p style="margin:10px 0 0"><?= esc($mission) ?></p></div>
                <?php } ?>
            </div>

            <h3 class="sub">Philosophy</h3>
            <div class="card"><p style="margin:0"><?= esc($school->philosophy) ?></p></div>

            <h3 class="sub">Goals</h3>
            <div class="card"><p class="quote" style="margin:0"><?= esc($school->goals) ?></p></div>
        </section>
    </main>

    <?= $this->include('includes/footer') ?>
</body>
</html>
