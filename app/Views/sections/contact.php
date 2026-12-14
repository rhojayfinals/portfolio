<section class="sec" id="contact">
    <div class="head"><h2>Let's <span class="hl">connect</span></h2><p class="note"><?= esc($p->text['contactNote']) ?></p></div>
    <div class="two">
        <div>
            <p><?= esc($p->text['contactInvite']) ?></p>
            <div class="info">
                <p><strong>Email:</strong> <a href="mailto:<?= esc($p->profile['email'], 'attr') ?>"><?= esc($p->profile['email']) ?></a></p>
                <?php if (! empty($p->profile['mobile'])) { ?><p><strong>Mobile:</strong> <a href="tel:<?= esc($p->profile['mobile'], 'attr') ?>"><?= esc($p->profile['mobile']) ?></a></p><?php } ?>
                <p><strong>Location:</strong> <?= esc($p->profile['location']) ?></p>
            </div>
            <div class="actions">
                <?php foreach ($p->profile['socials'] as $social) { ?>
                    <a class="btn alt" href="<?= esc($social['url'], 'attr') ?>" target="_blank" rel="noopener noreferrer"><?= esc($social['name']) ?></a>
                <?php } ?>
            </div>
        </div>

        <form id="contactForm" class="card" data-email="<?= esc($p->profile['email'], 'attr') ?>" novalidate>
            <div class="field"><label for="fName">Full Name</label><input id="fName" type="text" autocomplete="name"><div class="err" id="eName"></div></div>
            <div class="field"><label for="fEmail">Email Address</label><input id="fEmail" type="email" autocomplete="email"><div class="err" id="eEmail"></div></div>
            <div class="field"><label for="fSubject">Subject</label><input id="fSubject" type="text"><div class="err" id="eSubject"></div></div>
            <div class="field"><label for="fMessage">Message</label><textarea id="fMessage" rows="5"></textarea><div class="err" id="eMessage"></div></div>
            <div class="form-actions"><button class="btn" type="submit">Send Message</button></div>
            <div class="ok" id="formOk" role="status" hidden></div>
            <p class="small">This form is a frontend demonstration. For now, please email me directly. <a id="mailFallback" href="#">Send via email app</a></p>
        </form>
    </div>
</section>
