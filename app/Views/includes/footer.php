<footer class="footer">
    <p>&copy; <?= date('Y') ?> <?= esc($p->profile['fullName']) ?><?= isset($p->text['portfolioTitle']) ? ' | ' . esc($p->text['portfolioTitle']) : '' ?>. All rights reserved.</p>
</footer>

<button class="top-btn" id="topBtn" aria-label="Back to top">&uarr;</button>

<script src="<?= base_url('assets/js/script.js') ?>"></script>
