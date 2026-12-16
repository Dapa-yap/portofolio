<?php $p = $data['profile']; ?>
<section id="about"><div class="wrap">
    <div class="intro">
        <div class="intro-text">
            <span class="eyebrow"><?= t('about.title') ?></span>
            <h1><b><?= t('about.hi') ?></b><?= e($p['name']) ?></h1>
            <p><?= e(tr($p['bio'])) ?></p>
            <div class="acts">
                <a class="btn" href="<?= e(asset($p['cv'])) ?>"><?= t('about.cv') ?></a>
                <a class="btn ghost" href="#portfolio"><?= t('about.projects') ?></a>
            </div>
        </div>
        <div class="photo"><img src="<?= e(asset($p['photo'])) ?>" alt="<?= e(t('about.photo_alt') . ' ' . $p['name']) ?>"></div>
    </div>
    <div class="two">
        <div><h3><?= t('about.education') ?></h3><?php partial('timeline', ['items' => $data['education']]); ?></div>
        <div><h3><?= t('about.experience') ?></h3><?php partial('timeline', ['items' => $data['experience']]); ?></div>
    </div>
    <div class="folders">
    <?php foreach (['projects', 'certificates', 'awards'] as $key): ?>
        <div class="fd"><div class="p"></div><div class="p"></div>
            <div class="f"><b><?= count($data[$key]) ?></b><small><?= t('folder.' . $key) ?></small><em>∞</em></div>
        </div>
    <?php endforeach; ?>
    </div>
</div></section>
