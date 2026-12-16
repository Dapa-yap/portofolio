<section id="contact" class="lt"><div class="cg">
    <div>
        <div class="box">
            <h3 class="b"><?= t('contact.title') ?></h3>
            <p class="sub"><?= t('contact.sub') ?></p>
            <input class="fld" id="mn" placeholder="<?= e(t('contact.name')) ?>" aria-label="<?= e(t('contact.name')) ?>" maxlength="60">
            <label></label>
            <input class="fld" id="me" type="email" placeholder="<?= e(t('contact.email')) ?>" aria-label="<?= e(t('contact.email')) ?>" maxlength="120">
            <label></label>
            <textarea class="fld" id="mm" placeholder="<?= e(t('contact.message')) ?>" aria-label="<?= e(t('contact.message')) ?>" maxlength="1000"></textarea>
            <button class="btn" id="sendMsg"><?= t('contact.send') ?></button>
            <div class="note" id="msgNote"></div>
        </div>
        <div class="box fm">
            <h3><?= t('contact.find_me') ?></h3>
        <?php foreach ($data['socials'] as $s): ?>
            <a href="<?= e($s['url']) ?>" target="_blank" rel="noopener">
                <u style="background:<?= e($s['bg']) ?>"><?= e($s['icon']) ?></u>
                <span><?= e($s['name']) ?><small><?= e($s['handle']) ?></small></span>
            </a>
        <?php endforeach; ?>
        </div>
    </div>

    <div class="box">
        <h3><?= t('comment.title') ?></h3>
        <label><?= t('comment.label_name') ?></label>
        <input class="fld" id="cn" placeholder="<?= e(t('comment.ph_name')) ?>" maxlength="40">
        <label><?= t('comment.label_text') ?></label>
        <textarea class="fld" id="cc" placeholder="<?= e(t('comment.ph_text')) ?>" maxlength="300"></textarea>
        <button class="btn" id="sendC"><?= t('comment.send') ?></button>
        <div class="note" id="cNote"></div>
    </div>

    <div class="box">
        <h3><?= t('comment.list') ?> <span style="color:var(--blue)" id="cnt">(<?= count($comments) ?>)</span></h3>
        <div id="cl">
        <?php if (!$comments): ?>
            <div class="empty" id="noC"><?= t('comment.empty') ?></div>
        <?php endif; ?>
        <?php foreach ($comments as $c): ?>
            <div class="cm">
                <div class="av"><?= e(mb_strtoupper(mb_substr($c['name'], 0, 1))) ?></div>
                <div style="flex:1"><b><?= e($c['name']) ?><span><?= e(fmt_date($c['date'])) ?></span></b><p><?= e($c['text']) ?></p></div>
            </div>
        <?php endforeach; ?>
        </div>
    </div>
</div></section>
