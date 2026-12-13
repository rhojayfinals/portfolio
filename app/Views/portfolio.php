<!DOCTYPE html>
<html lang="en">
<?= $this->include('includes/header') ?>

<body>
    <a class="skip" href="#home">Skip to content</a>

    <?= $this->include('includes/nav') ?>

    <main>
        <?= $this->include('sections/home') ?>
        <?= $this->include('sections/skills') ?>
        <?= $this->include('sections/achievement') ?>
        <?= $this->include('sections/contact') ?>
        <?= $this->include('sections/favorites') ?>
        <?= $this->include('sections/about') ?>
    </main>

    <?= $this->include('includes/footer') ?>
</body>
</html>
